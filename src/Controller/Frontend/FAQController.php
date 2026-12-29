<?php

namespace App\Controller\Frontend;

use App\Entity\FAQ;
use App\Services\MenuService;
use App\Repository\FAQRepository;
use App\Repository\SettingsRepository;
use App\Controller\Backend\FAQCrudController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use App\Controller\Frontend\GeneraleController;
use Symfony\Component\Routing\Attribute\Route;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class FAQController extends AbstractController
{
    public function __construct(
        private FAQRepository $faqRepository,
        private Security $security,
        private GeneraleController $generaleController,
        private AdminUrlGenerator $adminUrlGenerator,
        private MenuService $menuService,
        private SettingsRepository $settingsRepository
    ) {
    }

    #[Route('/faq/', name: 'faq_index')]
    public function faqIndex(): Response
    {
        $faqlisting = $this->faqRepository->findBy(
            ['status' => 1],
            ['id' => 'DESC']
        );

        return $this->render('Frontend/faq/index/index.html.twig', [
            'faqlisting' => $faqlisting,
            'faqSettings' => $this->settingsRepository->getFaqSettings(),
        ]);
    }

    #[Route('/faq/{id}-{slug}', name: 'faq_page', requirements: ['slug' => '.+'])]
    public function faqPage(
        $id,
        $slug
    ): Response {
        $isAdmin = $this->security->isGranted('ROLE_ADMIN');
        $criteria = [
            'id' => $id,
            'slug' => $slug
        ];
        if (!$isAdmin) {
            $criteria['status'] = 1;
        }

        $faq = $this->faqRepository->findOneBy($criteria);

        if (!$faq) {
            throw $this->createNotFoundException('Page non trouvée.');
        }

        $faqSources = [];
        foreach ($faq->getSources() as $source) {
            $faqSources[] = [
                'title' => $source->getLibelle(),
                'createdAt' => $source->getCreatedAt(),
                'updatedAt' => $source->getUpdatedAT(),
                "citation" => $source->getCitation(),
                'url' => $this->menuService->getSlugPage($source->getParentId(), $source->getUrl()) . '.html/'
            ];
        }

        return $this->render('Frontend/faq/single/index.html.twig', [
            'faq' => $faq,
            'faqSources' => $faqSources,
            'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, FAQCrudController::class, $id)
        ]);
    }
}
