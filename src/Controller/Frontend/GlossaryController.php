<?php

namespace App\Controller\Frontend;

use App\Controller\Backend\GlossaryCrudController;
use Exception;
use App\Services\HomeService;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Repository\GlossaryRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

class GlossaryController extends AbstractController
{
    public function __construct(
        private HomeService $homeService,
        private GlossaryRepository $glossaryRepository,
        private AdminUrlGenerator $adminUrlGenerator,
        private GeneraleController $generaleController
    ) {
    }

    #[Route('glossaire/{slug}.html/', name: 'glossary_item', requirements: ['slug' => '.+'])]
    public function index(string $slug)
    {
        try {
            $glossary_item = $this->glossaryRepository->findOneBy([
                'url' => $slug,
                'online' => 1
            ]);

            if ($glossary_item) {
                $breadcrumb = $this->glossaryRepository->findBy(
                    ['online' => 1],
                    ['libelle' => 'ASC']
                );
                return $this->render('Frontend/Pages/glossary/index.html.twig', [
                    'glossary_item' => $glossary_item,
                    'breadcrumb' => $breadcrumb,
                    'slug' => $slug,
                    'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, GlossaryCrudController::class, $glossary_item->getId())

                ]);
            } else {
                $infoPage = $this->homeService->getInfoHome();
                return $this->render(
                    'Frontend/Pages/error404.html.twig',
                    [
                        'infoHomePage' => $infoPage,
                    ],
                    new Response('', Response::HTTP_NOT_FOUND)
                );
            }

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    private function getRouteEditBo($id)
    {
        return $this->adminUrlGenerator
            ->setController(GlossaryCrudController::class)
            ->setAction(Action::EDIT)
            ->setEntityId($id)
            ->generateUrl();
    }
}