<?php

namespace App\Controller\Exceptions;

use App\Services\HomeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ErrorHandler\Exception\FlattenException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

class ErrorController extends AbstractController
{
    #[Route('/error', name: 'error')]
    public function show(FlattenException $exception, Environment $environment, HomeService $homeService): Response
    {
        $view = "bundles/TwigBundle/Exception/error{$exception->getStatusCode()}.html.twig";
        $infoPage = $homeService->getInfoHome();
        if (!$environment->getLoader()->exists($view)) {
            $view = "bundles/TwigBundle/Exception/error.html.twig";
        }

        return $this->render($view, [
            'message' => $exception->getMessage(),
            'infoHomePage' => $infoPage,
        ]);
    }
}
