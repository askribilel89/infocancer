<?php

namespace App\Controller\OpenAI;

use App\Services\OpenAi\PageFaqGenerationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class PageFaqGenerationController extends AbstractController
{
    public function __construct(
        private readonly PageFaqGenerationService $pageFaqGenerationService
    ) {
    }

    #[Route('/admin_5AIC/api/page/{id}/generate-faq', name: 'page_generate_faq', methods: ['POST'], options: ['expose' => true])]
    public function generate(int $id): JsonResponse
    {
        @set_time_limit(300);
        ini_set('max_execution_time', '300');

        $result = $this->pageFaqGenerationService->generateForPage($id);

        if ($result === null) {
            return new JsonResponse([
                'success' => false,
                'error' => 'Page introuvable.',
            ], 404);
        }

        if (isset($result['error'])) {
            $messages = [
                'empty_prompt' => 'Le prompt de génération FAQ est vide. Renseignez-le dans Configuration > Général.',
                'openai' => 'La génération OpenAI a échoué. Vérifiez la clé API et réessayez.',
                'timeout' => 'OpenAI a mis trop de temps à répondre. Réessayez dans un instant.',
                'invalid_json' => 'La réponse de l’IA n’est pas exploitable. Réessayez ou ajustez le prompt dans Configuration > Général.',
            ];

            return new JsonResponse([
                'success' => false,
                'error' => $messages[$result['error']] ?? 'Erreur lors de la génération de la FAQ.',
            ], 422);
        }

        return new JsonResponse([
            'success' => true,
            'titleBlocFaq' => $result['titleBlocFaq'],
            'items' => $result['items'],
        ]);
    }
}
