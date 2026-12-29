<?php

namespace App\Controller\Backend;

use App\Form\GenerateFaqType;
use App\Services\GenerateFilesFaq;
use App\Repository\PageRepository;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use App\Services\OpenAi\FAQDataBuilderService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class GenerateFaqController extends AbstractController
{
    public function __construct(
        private FAQDataBuilderService $FAQDataBuilderService
    ) {}

    #[Route('/admin/generate/faq', name: 'admin_faq_generate')]
    public function generateFaq(Request $request): Response
    {
        $cancersTypes = $this->FAQDataBuilderService->getCancersTypes();
        $additionalInformation = $this->FAQDataBuilderService->getAdditionalInformation();

        return $this->render('Admin/FAQ/faq_generate_form.html.twig', [
            'cancersTypes' => $cancersTypes,
            'additionalInformation' => $additionalInformation,
        ]);
    }


    // Génération des fichiers FAQ à partir de la base de données

    #[Route('/admin/faq/generate/files', name: 'generate_files')]
    public function generateFiles(Request $request, PageRepository $pageRepository, GenerateFilesFaq $GenerateFilesFaq): Response
    {
        $projectDir = $this->getParameter('kernel.project_dir');
        $filesystem = new Filesystem();

        //////////////////////////////////////////////////////// Types de Cancer
        $cancerTypes = $pageRepository->findBy(
            ['parentId' => 4, 'online' => 1],
            ['libelle' => 'ASC']
        );

        // récupérer leurs IDs
        $cancerTypesIds = array_map(fn($e) => $e->getId(), $cancerTypes);

        // sous-enfants dont parentId est dans la liste
        $cancerTypesChildren = [];
        if (!empty($cancerTypesIds)) {
            $cancerTypesChildren = $pageRepository->findBy(
                ['parentId' => $cancerTypesIds, 'online' => 1],
                ['libelle' => 'ASC']
            );
        }

        // fusionner enfants et sous-enfants
        $allCancerTypes = array_merge($cancerTypes, $cancerTypesChildren);

        $GenerateFilesFaq->generateFilesFromMenus(
            $allCancerTypes,
            $pageRepository,
            "$projectDir/public/faq-data",
            $filesystem
        );

        //////////////////////////////////////////////////////// Additional Information
        $additionalInformation = $pageRepository->findBy(
            ['parentId' => ['5', '6'], 'online' => 1],
            ['libelle' => 'ASC']
        );

        // récupérer leurs IDs
        $additionalInformationIds = array_map(fn($e) => $e->getId(), $additionalInformation);

        // sous-enfants dont parentId est dans la liste
        $additionalInformationChildren = [];
        if (!empty($additionalInformationIds)) {
            $additionalInformationChildren = $pageRepository->findBy(
                ['parentId' => $additionalInformationIds, 'online' => 1],
                ['libelle' => 'ASC']
            );
        }

        // fusionner enfants et sous-enfants
        $allAdditionalInformation = array_merge($additionalInformation, $additionalInformationChildren);

        $GenerateFilesFaq->generateFilesFromMenus(
            $allAdditionalInformation,
            $pageRepository,
            "$projectDir/public/faq-data",
            $filesystem,
        );

        $this->addFlash('success', 'Les fichiers ont été générés avec succès.');

        return $this->redirectToRoute('admin', ['routeName' => 'admin_faq_generate']);
    }
}
