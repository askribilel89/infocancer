<?php

namespace App\Controller\Frontend;

use App\Controller\Backend\HomeCrudController;
use Exception;
use App\Repository\HomeRepository;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class HomeController extends AbstractController
{
    public function __construct(private GeneraleController $generaleController , private AdminUrlGenerator $adminUrlGenerator)
    {
        
    }

    #[Route('/', name: 'home_page', options: ['sitemap' => true])]
    public function dashboard(HomeRepository $homeRepository): Response
    {
        try {
            return $this->render('Frontend/Pages/home/home.html.twig', [
                'infoHomePage' => $homeRepository->findByIdAsArray(1),
                'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, HomeCrudController::class, 1)
            ]);
        } catch (Exception $e) {

            dd($e->getMessage());
        }
    }
}
