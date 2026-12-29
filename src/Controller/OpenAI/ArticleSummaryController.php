<?php
namespace App\Controller\OpenAI;

use App\Services\OpenAi\ArticleSummaryService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ArticleSummaryController extends AbstractController
{
    public function __construct(
        private ArticleSummaryService $summaryService
    ) {}
    
    #[Route('/article/{id}/summary', name: 'article_summary')]
    public function summary(int $id, Request $request): JsonResponse
    {
        try {
            $summary = $this->summaryService->createSummary($id);
        
            return new JsonResponse([
                'success' => true,
                'summary' => $summary,
            ]);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'success' => false,
                'error' => 'Erreur lors de la génération du résumé.',
            ], 500);
        }
    }
}
