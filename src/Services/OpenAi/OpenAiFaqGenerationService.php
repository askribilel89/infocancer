<?php

namespace App\Services\OpenAi;

use App\Repository\FAQConfigPromptRepository;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class OpenAiFaqGenerationService
{
    private const MODEL = 'gpt-4.1';

    private readonly string $apiKey;
    private readonly string $baseUrl;
    private readonly string $faqPath;
    private FAQConfigPromptRepository $faqconfigRepository;

    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly OpenAiFileUploaderService $uploader,
        string $openaiFilesPath,
        string $openaiApiKey,
        FAQConfigPromptRepository $faqconfigRepository
    ) {
        $this->apiKey = $openaiApiKey;
        $this->baseUrl = 'https://api.openai.com/v1';
        $this->faqPath = $openaiFilesPath;
        $this->faqconfigRepository = $faqconfigRepository;
    }

    private function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type'  => 'application/json',
        ];
    }

    public function generateFaq(array $sources): ?array
    {
        if ($sources === []) {
            throw new \RuntimeException('Aucun fichier source à envoyer.');
        }

        $fileIds = [];
        foreach ($sources as $source) {
            $filePath = $this->faqPath.'/'.$source.'.txt';
            if (!is_file($filePath)) {
                throw new \RuntimeException("Fichier non trouvé : {$filePath}");
            }
            $fileIds[] = $this->uploader->upload($filePath);
        }

        $vectorStoreId = $this->createVectorStore($fileIds);
        $this->waitUntilVectorStoreReady($vectorStoreId, $fileIds);

        $config = $this->faqconfigRepository->find(1);
        $instructions = trim((string) ($config?->getInstructions() ?? ''));
        $prompt = trim((string) ($config?->getPrompt() ?? ''));
        if ($instructions === '') {
            throw new \RuntimeException('Les instructions de génération FAQ sont vides.');
        }
        if ($prompt === '') {
            throw new \RuntimeException('Le prompt de génération FAQ est vide.');
        }

        $response = $this->requestJson('POST', '/responses', [
            'model' => self::MODEL,
            'instructions' => $instructions,
            'input' => $prompt,
            'tools' => [[
                'type' => 'file_search',
                'vector_store_ids' => [$vectorStoreId],
            ]],
            'tool_choice' => ['type' => 'file_search'],
        ]);

        if (($response['status'] ?? null) === 'failed') {
            $message = $response['error']['message'] ?? 'Échec de la génération FAQ.';
            throw new \RuntimeException($message);
        }

        $faqContent = $this->readFaqFromResponse($response);
        if ($faqContent === null) {
            throw new \RuntimeException('La réponse OpenAI ne contient pas une FAQ au format attendu.');
        }

        return [
            'responseId' => $response['id'] ?? null,
            'fileId' => $fileIds[array_key_last($fileIds)] ?? null,
            'faqContent' => json_encode($faqContent, JSON_UNESCAPED_UNICODE),
        ];
    }

    /**
     * @param list<string> $fileIds
     */
    private function createVectorStore(array $fileIds): string
    {
        $store = $this->requestJson('POST', '/vector_stores', [
            'name' => 'faq-generation',
            'file_ids' => array_values($fileIds),
        ]);

        if (!isset($store['id'])) {
            throw new \RuntimeException('Création du vector store impossible.');
        }

        return (string) $store['id'];
    }

    /**
     * @param list<string> $fileIds
     */
    private function waitUntilVectorStoreReady(string $vectorStoreId, array $fileIds): void
    {
        $expected = count($fileIds);
        $deadline = microtime(true) + 120;
        $reattached = false;

        while (true) {
            $store = $this->requestJson('GET', '/vector_stores/'.$vectorStoreId);
            $status = $store['status'] ?? '';
            $counts = $store['file_counts'] ?? [];
            $failed = (int) ($counts['failed'] ?? 0);
            $completed = (int) ($counts['completed'] ?? 0);
            $total = (int) ($counts['total'] ?? 0);
            $usageBytes = (int) ($store['usage_bytes'] ?? 0);

            if ($failed > 0) {
                throw new \RuntimeException('Un ou plusieurs fichiers n’ont pas pu être indexés.');
            }

            if ($status === 'completed' && $completed >= $expected && $usageBytes > 0) {
                return;
            }

            if ($status === 'completed' && $total === 0 && !$reattached) {
                $this->attachFiles($vectorStoreId, $fileIds);
                $reattached = true;
            }

            if ($status === 'expired' || $status === 'failed') {
                throw new \RuntimeException('L’indexation des fichiers a échoué.');
            }

            if (microtime(true) >= $deadline) {
                throw new \RuntimeException('L’indexation des fichiers a dépassé le délai d’attente.');
            }

            usleep(1000000);
        }
    }

    /**
     * @param list<string> $fileIds
     */
    private function attachFiles(string $vectorStoreId, array $fileIds): void
    {
        foreach ($fileIds as $fileId) {
            try {
                $this->requestJson('POST', '/vector_stores/'.$vectorStoreId.'/files', [
                    'file_id' => $fileId,
                ]);
            } catch (\RuntimeException $e) {
                if (!str_contains(strtolower($e->getMessage()), 'already')) {
                    throw $e;
                }
            }
        }
    }

    private function readFaqFromResponse(array $response): ?array
    {
        foreach ($response['output'] ?? [] as $item) {
            if (($item['type'] ?? '') !== 'message') {
                continue;
            }

            foreach ($item['content'] ?? [] as $content) {
                if (($content['type'] ?? '') !== 'output_text' || !isset($content['text'])) {
                    continue;
                }

                $faq = $this->extractFaq((string) $content['text']);
                if ($faq !== null) {
                    return $faq;
                }
            }
        }

        return null;
    }

    private function extractFaq(string $text): ?array
    {
        $text = trim($text);
        $text = preg_replace('/^```(?:json)?\s*/i', '', $text) ?? $text;
        $text = preg_replace('/\s*```$/', '', $text) ?? $text;

        $decoded = json_decode($text, true);
        if (!is_array($decoded)) {
            $start = strpos($text, '{');
            $end = strrpos($text, '}');
            if ($start === false || $end === false || $end <= $start) {
                return null;
            }
            $decoded = json_decode(substr($text, $start, $end - $start + 1), true);
        }

        if (!is_array($decoded) || !isset($decoded['title'], $decoded['faq']) || !is_array($decoded['faq'])) {
            return null;
        }

        return $decoded;
    }

    private function requestJson(string $method, string $path, ?array $json = null): array
    {
        $options = [
            'headers' => $this->getHeaders(),
            'timeout' => 180,
        ];
        if ($json !== null) {
            $options['json'] = $json;
        }

        $response = $this->client->request($method, $this->baseUrl.$path, $options);
        $data = $response->toArray(false);

        if ($response->getStatusCode() >= 400) {
            $message = $data['error']['message'] ?? ('Erreur OpenAI HTTP '.$response->getStatusCode());
            throw new \RuntimeException($message);
        }

        return $data;
    }
}
