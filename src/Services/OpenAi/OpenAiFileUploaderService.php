<?php
declare(strict_types=1);

namespace App\Services\OpenAi;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;

final class OpenAiFileUploaderService
{
    private readonly string $apiKey;
    private readonly string $baseUrl;

    public function __construct(
        private readonly HttpClientInterface $client,
        string $openaiApiKey,
        ?string $openaiBaseUrl = null
    ) {
        $this->apiKey  = $openaiApiKey;
        $this->baseUrl = rtrim($openaiBaseUrl ?: 'https://api.openai.com/v1', '/');
    }

    /**
     * Upload un fichier et retourne son file_id.
     */
    public function upload(string $absolutePath, ?string $displayFilename = null): string
    {
        if (!is_file($absolutePath)) {
            throw new \RuntimeException("Fichier introuvable: {$absolutePath}");
        }

        $displayFilename ??= basename($absolutePath);

        $fields = [
            'purpose' => 'assistants',
            'file'    => DataPart::fromPath($absolutePath, $displayFilename),
        ];
        $form = new FormDataPart($fields);

        $headers = array_merge(
            ['Authorization' => 'Bearer ' . $this->apiKey],
            $form->getPreparedHeaders()->toArray()
        );

        $resp = $this->client->request('POST', $this->baseUrl . '/files', [
            'headers' => $headers,
            'body'    => $form->bodyToString(),
        ]);

        $data = $resp->toArray(false);

        if (!isset($data['id'])) {
            $msg = $data['error']['message'] ?? 'Réponse invalide (pas de file_id).';
            throw new \RuntimeException('Upload échoué: ' . $msg);
        }

        return (string) $data['id'];
    }
}
