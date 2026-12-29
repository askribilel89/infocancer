<?php

namespace App\Services;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class IndexNowService
{
    private HttpClientInterface $httpClient;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function submitUrls(array $urlList, string $host, string $key, string $keyLocation): array
    {
        $endpoint = 'https://api.indexnow.org/indexnow';

        $payload = [
            'host' => $host,
            'key' => $key,
            'keyLocation' => $keyLocation,
            'urlList' => $urlList,
        ];
        
        $response = $this->httpClient->request('POST', $endpoint, [
            'json' => $payload,
        ]);
        return [
            'statusCode' => $response->getStatusCode(),
        ];
    }
}
