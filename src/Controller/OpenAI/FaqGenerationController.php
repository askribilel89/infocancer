<?php

namespace App\Controller\OpenAI;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Routing\Attribute\Route;
use App\Services\OpenAi\OpenAiFaqStorageService;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\OpenAi\OpenAiFaqGenerationService;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class FaqGenerationController extends AbstractController
{
    public function __construct(
        private readonly OpenAiFaqGenerationService $openAiFaqGenerationService,
        private OpenAiFaqStorageService $openAiFaqStorageService,
    ) {}

    #[Route('/openai-generate-faq', name: 'app_openai_generate_faq')]
    public function generate(Request $request, CsrfTokenManagerInterface $csrf): JsonResponse
    {
        $payload = json_decode($request->getContent(), true) ?? [];

        $token = $payload['_token'] ?? null;
        if (!$csrf->isTokenValid(new CsrfToken('faq_ajax', (string) $token))) {
            return new JsonResponse(['message' => 'CSRF token invalide'], 400);
        }

        $cancers = $payload['cancers'] ?? [];
        $additionalInformation = $payload['additionalInformation'] ?? [];

        try {
            $sources = array_merge($cancers, $additionalInformation);
            $faq = $this->openAiFaqGenerationService->generateFaq($sources);

            $faqContent = json_decode($faq['faqContent'], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return new JsonResponse([
                    'status' => 'error',
                    'message' => 'La réponse OpenAI n\'est pas un JSON valide.',
                    'rawResponse' => $faq['faqContent'], // Afficher la réponse brute pour debug
                ], 500);
            }

            $this->openAiFaqStorageService->createPageFAQ($faqContent, $sources);

            return new JsonResponse([
                'status' => 'completed',
                'faqContent' => $faqContent,
            ]);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
