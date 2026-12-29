<?php

namespace App\Services\OpenAi;

use App\Repository\PageRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\SummaryConfigPromptRepository;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ArticleSummaryService
{
    private readonly string $apiKey;
    private readonly string $baseUrl;
    private HttpClientInterface $client;
    private SummaryConfigPromptRepository $summaryConfigRepository;
    private PageRepository $pageRepository;
    private ArticleToMarkdown $articleToMarkdown;
    private EntityManagerInterface $em;

    public function __construct(
        SummaryConfigPromptRepository $summaryConfigRepository,
        PageRepository $pageRepository,
        ArticleToMarkdown $articleToMarkdown,
        HttpClientInterface $client,
        EntityManagerInterface $em,
        string $openaiApiKey
    ) {
        $this->summaryConfigRepository = $summaryConfigRepository;
        $this->pageRepository = $pageRepository;
        $this->em = $em;
        $this->articleToMarkdown = $articleToMarkdown;
        $this->client = $client;
        $this->apiKey = $openaiApiKey;
        $this->baseUrl = 'https://api.openai.com/v1';
    }

    public function createSummary(int $article_id)
    {
        $article = $this->pageRepository->find($article_id);
        if (!$article) {
            return false;
        }

        $paragraphes = iterator_to_array($article->getParagraphes() ?? []);
        $markdownArticle = $this->articleToMarkdown->build($paragraphes);

        if (trim($markdownArticle) === '') {
            return null;
        }

        $summaryHtml = $this->generateSummaryWithOpenAi($markdownArticle);
        if (trim($summaryHtml) === '') {
            return null;
        }

        $article->setSummary($summaryHtml);
        $this->em->flush();

        return $summaryHtml;
    }

    private function generateSummaryWithOpenAi(string $markdownArticle): string
    {
        $config = $this->summaryConfigRepository->find(1);
        $instructions = $config?->getInstructions() ?? 'Tu es un assistant de rédaction scientifique très rigoureux.';
        $prompt = $config?->getPrompt() ?? '';
        
        $userPrompt = $prompt
        . "\n\nVoici l'article à résumer :\n\n"
        . $markdownArticle;

        try {
            $response = $this->client->request('POST', $this->baseUrl . '/chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'model'    => 'gpt-4.1-mini',
                    'messages' => [
                        [
                            'role'    => 'system',
                            'content' => $instructions,
                        ],
                        [
                            'role'    => 'user',
                            'content' => $userPrompt,
                        ],
                    ],
                ],
            ]);

            $data = $response->toArray(false); // false => pas d’exception auto

            if (!isset($data['choices'][0]['message']['content'])) {
                return '';
            }

            return trim((string) $data['choices'][0]['message']['content']);
        } catch (\Throwable $e) {
            return '';
        }
    }
}
