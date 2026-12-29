<?php

namespace App\Controller\Frontend;

use App\Repository\ParagraphesPageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class PdfRedirectionController extends AbstractController
{
    #[Route('/uploads/pdf/{filePath<.+>}', name: 'app_frontend_pdf_redirection')]
    public function index(string $filePath, ParagraphesPageRepository $paragraphesPageRepository): Response
    {
        if (preg_match('/-(\d+)\.pdf$/', $filePath, $matches)) {
            $id = $matches[1];
        } else {
            throw $this->createNotFoundException();
        }

        $paragraphe = $paragraphesPageRepository->find($id);
        if (!$paragraphe) {
            throw $this->createNotFoundException();
        }

        $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/pdf/';

        $files = glob($uploadDir . '*-' . $id . '.pdf');

        if (!$files || !file_exists($files[0])) {
            throw $this->createNotFoundException();
        }

        $filePath = $files[0];
        $siteUrl = $_ENV['SITE_URL'];
        $relativePath = $siteUrl . str_replace($this->getParameter('kernel.project_dir') . '/public', '', $filePath);
        return $this->redirect($relativePath);
    }
}
