<?php

namespace App\Controller\Frontend;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class MediaController extends AbstractController
{
    #[Route('/img/{slug}', name: 'app_frontend_media', requirements: ['slug' => '.+'])]
    public function imageProcessing(string $slug): Response
    {
        $oldUrl = $_ENV['SITE_URL'].'/img/'.$slug;
        $newUrl = str_replace($_ENV['SITE_URL'].'/img/', $_ENV['SITE_URL'].'/uploads/images/', $oldUrl);

        return new RedirectResponse($newUrl, RedirectResponse::HTTP_MOVED_PERMANENTLY);
    }
}