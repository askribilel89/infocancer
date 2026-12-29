<?php

namespace App\Controller\Frontend;

use App\Controller\Backend\CmsCrudController;
use Exception;
use App\Form\ContactType;
use App\Services\HomeService;
use App\Services\MenuService;
use App\Repository\CmsRepository;
use App\Repository\GlossaryRepository;
use App\Repository\SettingsRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;


class CmsController extends AbstractController
{
    public function __construct(
        private CmsRepository $cmsRepository,
        private MenuService $menuService,
        private TranslatorInterface $translatorInterface,
        private HomeService $homeService,
        private SettingsRepository $settingsRepository,
        private GlossaryRepository $glossaryRepository,
        private AdminUrlGenerator $adminUrlGenerator,
        private GeneraleController $generaleController,

    ) {
    }

    #[Route('/cms/{url}', name: 'cms_page')]
    public function index(string $url)
    {
        try {
            $page = $this->cmsRepository->findOneBy([
                'url' => $url,
                'online' => 1
            ]);

            if ($page) {
                $page_id = $page->getId();

                if ($page_id == 2) {
                    // Sitemap
                    return $this->render('Frontend/Pages/cms/sitemap.html.twig', [
                        'page' => $page,
                    ]);
                } elseif ($page_id == 4) {
                    // Contact
                    $localistions = $this->menuService->getOneMenuByCritere('url', 'localisations');
                    $ChildrenLocalistions = $this->menuService->getChoicesLocation($localistions->getId(), 3);
                    $form = $this->createForm(ContactType::class, null, [
                        'localisations' => $ChildrenLocalistions
                    ]);
                    return $this->render('Frontend/Pages/cms/contact.html.twig', [
                        'page' => $page,
                        'form' => $form->createView(),
                        'configPageContact' => $this->settingsRepository->getInfosPageContact(),
                        'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, CmsCrudController::class , $page_id)
                    ]);
                } elseif ($page_id == 46) {
                    // Glossaire
                    $breadcrumb = $this->glossaryRepository->findBy(
                        ['online' => 1],
                        ['libelle' => 'ASC']
                    );
                    return $this->render('Frontend/Pages/cms/glossary.html.twig', [
                        'page' => $page,
                        'breadcrumb' => $breadcrumb,
                        'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, CmsCrudController::class, $page_id)
                    ]);
                } else {
                    return $this->render('Frontend/Pages/cms/index.html.twig', [
                        'page' => $page,
                        'slug' => $url,
                        'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, CmsCrudController::class, $page_id)
                    ]);
                }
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
}