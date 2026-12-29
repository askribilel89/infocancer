<?php

namespace App\Controller\Frontend\API;

use Exception;
use App\Services\ContactService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ContactController extends AbstractController
{
    public function __construct(
        private ContactService $contactService,
        private TranslatorInterface $translatorInterface,
    ) {
    }

    #[Route('/api/send/message', name: 'send_message', options: ['expose' => true])]
    public function sendMessage(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            $this->contactService->sendContactMessage($data);

            return $this->json([
                'success' => true,
                'message' => $this->translatorInterface->trans('msg_success_send_message'),
            ]);
        } catch (Exception $e) {
            return $this->json([
                'success' => 'false',
                'message' => $e->getMessage(),
            ]);
        }
    }
}
