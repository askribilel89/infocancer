<?php

namespace App\Controller\OpenAI;

use Symfony\Component\Routing\Attribute\Route;
use App\Services\OpenAi\AssistantManagerService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class OpenAiAssistantController extends AbstractController
{
    public function __construct(
        private readonly AssistantManagerService $assistantManagerService
    ) {}

    #[Route('/openai-list-assistants', name: 'app_openai_list_assistants')]
    public function listAssistants(): JsonResponse
    {
        try {
            $assistants = $this->assistantManagerService->listAssistants();

            return new JsonResponse([
                'status' => 'success',
                'assistants' => $assistants,
            ]);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    #[Route('/openai-create-assistant', name: 'app_openai_create_assistant')]
    public function create(): JsonResponse
    {
        try {
            $assistant = $this->assistantManagerService->createAssistant();

            return new JsonResponse([
                'status' => 'success',
                'assistant' => $assistant,
            ]);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    #[Route('/openai-modify-assistant', name: 'app_openai_modify_assistant')]
    public function modify(): JsonResponse
    {
        try {
            $assistant = $this->assistantManagerService->updateAssistant();

            return new JsonResponse([
                'status' => 'success',
                'assistant' => $assistant,
            ]);
        } catch (\Throwable $e) {
            return new JsonResponse([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
