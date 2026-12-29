<?php

namespace App\Services\OpenAi;

use App\Repository\FAQConfigPromptRepository;
use App\Services\OpenAi\OpenAiFileUploaderService;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class AssistantManagerService
{
    private readonly string $apiKey;
    private readonly string $assistantId;
    private readonly string $baseUrl;
    private FAQConfigPromptRepository $faqconfigRepository;

    public function __construct(
        private readonly HttpClientInterface $client,
        private readonly OpenAiFileUploaderService $uploader,
        string $openaiApiKey,
        string $assistantId,
        FAQConfigPromptRepository $faqconfigRepository,
    ) {
        $this->apiKey = $openaiApiKey;
        $this->assistantId = $assistantId;
        $this->baseUrl = 'https://api.openai.com/v1';
        $this->faqconfigRepository = $faqconfigRepository;
    }

    private function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type'  => 'application/json',
            'OpenAI-Beta'   => 'assistants=v2',
        ];
    }

    public function listAssistants(): array
    {
        $response = $this->client->request('GET', $this->baseUrl . '/assistants', [
            'headers' => $this->getHeaders(),
        ]);

        return $response->toArray();
    }

    public function createAssistant(): array
    {
        $assistantResponse = $this->client->request('POST', $this->baseUrl . '/assistants', [
            'headers' => $this->getHeaders(),
            'json' => [
                'model' => 'gpt-4.1',
                'name' => 'Assistant Générateur de FAQ',
                'instructions' => 'Tu es un assistant expert en création de FAQ SEO-friendly qui génère des questions/réponses exclusivement à partir des données fournies.',
                'tools' => [['type' => 'file_search']],
            ],
        ]);

        $assistantData = $assistantResponse->toArray();

        return [
            'assistant' => $assistantData,
            'message' => 'Assistant créé avec succès et vector store attaché.',
        ];
    }


    public function updateAssistant(): array
    {
        $instructions = $this->faqconfigRepository->find(1)->getInstructions();
        $this->client->request('POST', $this->baseUrl . "/assistants/{$this->assistantId}", [
            'headers' => $this->getHeaders(),
            'json' => [
                'instructions' => $instructions,
            ],
        ]);

        return [
            'status' => 'updated',
        ];
    }
}
