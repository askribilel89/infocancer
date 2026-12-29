<?php

namespace App\Services\OpenAi;

use App\Entity\Page;
use App\Repository\PageRepository;
use App\Repository\SettingsRepository;
use App\Services\PagesServices;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class PageFaqGenerationService
{
    private readonly string $apiKey;
    private readonly string $baseUrl;

    public function __construct(
        private readonly SettingsRepository $settingsRepository,
        private readonly PageRepository $pageRepository,
        private readonly PagesServices $pagesServices,
        private readonly ArticleToMarkdown $articleToMarkdown,
        private readonly HttpClientInterface $client,
        string $openaiApiKey
    ) {
        $this->apiKey = $openaiApiKey;
        $this->baseUrl = 'https://api.openai.com/v1';
    }

    /**
     * @return array{titleBlocFaq: string, items: list<array{question: string, answer: string}>}|null
     */
    public function generateForPage(int $pageId): ?array
    {
        $page = $this->pageRepository->find($pageId);
        if (!$page instanceof Page) {
            return null;
        }

        $instructions = $this->sanitizeAdminInstructions(
            (string) ($this->settingsRepository->getAllSettings()?->getFaqGenerationPrompt() ?? '')
        );
        if ($instructions === '') {
            return ['error' => 'empty_prompt'];
        }

        $content = $this->articleToMarkdown->build(iterator_to_array($page->getParagraphes() ?? []));
        if (trim($content) === '') {
            return ['error' => 'empty_content'];
        }
        $content = mb_substr($content, 0, 12000);

        $userPrompt = $this->buildUserPrompt($page, $content, $instructions);
        $raw = $this->callOpenAi($userPrompt);
        if ($raw === 'TIMEOUT') {
            return ['error' => 'timeout'];
        }
        if ($raw === '') {
            return ['error' => 'openai'];
        }

        $parsed = $this->parseFaqJson($raw);
        if ($parsed === null) {
            return ['error' => 'invalid_json'];
        }

        return $parsed;
    }

    private function buildUserPrompt(Page $page, string $content, string $instructions): string
    {
        $title = trim((string) $page->getLibelle());
        $metaDescription = trim((string) ($page->getMetas()?->getDescr() ?? ''));
        $breadcrumb = $this->formatBreadcrumb($page);

        $title = $title !== '' ? $title : '(non renseigné)';
        $metaDescription = $metaDescription !== '' ? $metaDescription : '(non renseignée)';

        return $instructions
            . "\n\nCONTEXTE DE LA PAGE :\n"
            . "Titre : {$title}\n"
            . "Meta description : {$metaDescription}\n"
            . "Fil d’Ariane : {$breadcrumb}\n\n"
            . "Contenu (titres et textes des paragraphes uniquement) :\n{$content}\n\n"
            . "FORMAT DE SORTIE (obligatoire) :\n"
            . "Réponds uniquement par un JSON valide, sans markdown, sans commentaire, avec exactement cette structure :\n"
            . '{"title":"…","items":[{"question":"…","answer":"<p>…</p>"}]}';
    }

    private function sanitizeAdminInstructions(string $prompt): string
    {
        $prompt = trim($prompt);
        if ($prompt === '') {
            return '';
        }

        foreach (['CONTEXTE DE LA PAGE', 'FORMAT DE SORTIE'] as $marker) {
            $pos = mb_stripos($prompt, $marker);
            if ($pos !== false) {
                $prompt = trim(mb_substr($prompt, 0, $pos));
            }
        }

        $prompt = preg_replace('/\{\{[^}]+\}\}/', '', $prompt) ?? $prompt;

        return trim($prompt);
    }

    private function formatBreadcrumb(Page $page): string
    {
        $parts = ['Accueil'];
        $items = $this->pagesServices->getBreadcrumbWithSlug($page->getParentId(), $page->getUrl(), true);

        if (is_array($items)) {
            foreach ($items as $item) {
                $label = trim((string) ($item['libelle'] ?? ''));
                if ($label !== '' && !in_array($label, $parts, true)) {
                    $parts[] = $label;
                }
            }
        }

        $current = trim((string) $page->getLibelle());
        if ($current !== '' && !in_array($current, $parts, true)) {
            $parts[] = $current;
        }

        return implode(' > ', $parts);
    }

    private function callOpenAi(string $userPrompt): string
    {
        if (trim($this->apiKey) === '') {
            return '';
        }

        try {
            $response = $this->client->request('POST', $this->baseUrl . '/chat/completions', [
                'timeout' => 90,
                'max_duration' => 90,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-4o-mini',
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.4,
                    'max_tokens' => 1800,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Tu es un assistant de rédaction scientifique et SEO très rigoureux. Tu réponds uniquement en JSON valide.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $userPrompt,
                        ],
                    ],
                ],
            ]);

            $data = $response->toArray(false);
            if (!isset($data['choices'][0]['message']['content'])) {
                return '';
            }

            return trim((string) $data['choices'][0]['message']['content']);
        } catch (TransportExceptionInterface) {
            return 'TIMEOUT';
        } catch (\Throwable) {
            return '';
        }
    }

    /**
     * @return array{titleBlocFaq: string, items: list<array{question: string, answer: string}>}|null
     */
    private function parseFaqJson(string $raw): ?array
    {
        $json = $raw;
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $raw, $m)) {
            $json = $m[1];
        }

        $data = json_decode($json, true);
        if (!is_array($data)) {
            return null;
        }

        $title = trim((string) ($data['title'] ?? $data['titleBlocFaq'] ?? 'Questions fréquentes'));
        $itemsRaw = $data['items'] ?? $data['faq'] ?? [];
        if (!is_array($itemsRaw)) {
            return null;
        }

        $items = [];
        foreach ($itemsRaw as $row) {
            if (!is_array($row)) {
                continue;
            }
            $question = trim((string) ($row['question'] ?? ''));
            $answer = trim((string) ($row['answer'] ?? $row['reponse'] ?? ''));
            if ($question === '' || $answer === '') {
                continue;
            }
            if (!str_contains($answer, '<')) {
                $answer = '<p>' . htmlspecialchars($answer, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>';
            }
            $items[] = [
                'question' => mb_substr($question, 0, 500),
                'answer' => $answer,
            ];
        }

        if ($items === []) {
            return null;
        }

        return [
            'titleBlocFaq' => mb_substr($title !== '' ? $title : 'Questions fréquentes', 0, 255),
            'items' => array_slice($items, 0, 10),
        ];
    }
}
