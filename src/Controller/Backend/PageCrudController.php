<?php

namespace App\Controller\Backend;

use App\Form\MenuType;
use App\Entity\Page;
use App\Form\BlocFaqType;
use App\Form\FaqItemType;
use App\Form\FormEmbdedField;
use Doctrine\ORM\QueryBuilder;
use App\Form\ParagraphesPageType;
use App\Repository\PageRepository;
use App\Helpers\enums\PostionTextBanner;
use Doctrine\ORM\EntityManagerInterface;
use App\Helpers\enums\PositionImageBanner;
use App\Repository\ParagraphesPageRepository;
use App\Services\GlobalService;
use App\Services\MenuService;
use App\Services\PagesServices;
use Symfony\Component\Routing\Attribute\Route;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use Symfony\Component\HttpFoundation\RequestStack;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Orm\EntityRepository;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\HiddenField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class PageCrudController extends AbstractCrudController
{
    private $versioning;
    public function __construct(
        private EntityManagerInterface $entityManagerInterface,
        private PageRepository $pageRepository,
        private RequestStack $requestStack,
        private EntityRepository $entityRepository,
        private PagesServices $pagesServices,
        private MenuService $menuService,
        private GlobalService $globalService,
        private AdminUrlGenerator $adminUrlGenerator,
        private ParagraphesPageRepository $paragraphesPageRepository
    ) {
        $this->versioning = $_ENV['VERSIONING'] ?? '0.0.0';

    }

    public function getModePage(): ?string
    {
        return $this->requestStack->getCurrentRequest()?->query->get('mode');
    }

    public function getDefaultSort(): array
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return [
                'defaultCritere' => null,
                'defaultSortValue' => null,
            ];
        }

        return [
            'defaultCritere' => $request->cookies->get('defaultCritere'),
            'defaultSortValue' => $request->cookies->get('defaultSortValue'),
        ];
    }

    public static function getEntityFqcn(): string
    {
        return Page::class;
    }

    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $mode = $this->getModePage();

        $dataCookies = $this->getDefaultSort();
        $response = $this->entityRepository->createQueryBuilder($searchDto, $entityDto, $fields, $filters);
        if ($mode == 'portail') {
            $response->andWhere('entity.pageType = :pageType');
            $response->setParameter('pageType', $mode);
        }
        if ($dataCookies['defaultSortValue'] !== null && $dataCookies['defaultCritere'] !== null) {
            $allowedCriteria = ['id', 'libelle', 'url', 'updatedAT', 'createdAt', 'lastDateUpdate', 'position', 'parentId'];
            $allowedDirections = ['ASC', 'DESC'];
            $critere = $dataCookies['defaultCritere'];
            $direction = strtoupper((string) $dataCookies['defaultSortValue']);
            if (in_array($critere, $allowedCriteria, true) && in_array($direction, $allowedDirections, true)) {
                $response->orderBy('entity.' . $critere, $direction);
            }
        }
        return $response;
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addCssFile('bundles/fmelfinder/css/elfinder.min.css')
            ->addCssFile('bundles/fmelfinder/css/theme.css')
            ->addJsFile('bundles/fmelfinder/js/elfinder.min.js')
            ->addJsFile('bundles/fmelfinder/js/i18n/elfinder.fr.js')
            ->addCssFile('custom-bo/css/menu/form-menu.css')
            ->addJsFile('custom-bo/js/biblio/Sortable.min.js')
            ->addCssFile('custom-bo/css/elFinder/elFinder.css')
            ->addCssFile('custom-bo/js/biblio/toastr/css/toastr.min.css')
            ->addJsFile('custom-bo/js/functions/fun_elefinder.js')
            ->addJsFile('custom-bo/js/biblio/toastr/js/toastr.min.js')
            ->addJsFile('custom-bo/js/functions/callApi.js')
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-seo.js?v=' . $this->versioning)->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/menu/form-add-pages.js?v=' . $this->versioning)->onlyWhenCreating())
            ->addJsFile(Asset::new('custom-bo/js/menu/form-edit-pages.js?v=' . $this->versioning)->onlyWhenUpdating())
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-banner.js?v=' . $this->versioning)->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-content.js?v=' . $this->versioning)->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-faq.js?v=' . $this->versioning)->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-faq-edit.js?v=' . $this->versioning)->onlyWhenUpdating())
            ->addJsFile(Asset::new('custom-bo/js/menu/tabs-content-edit.js?v=' . $this->versioning)->onlyWhenUpdating())
            ->addJsFile(Asset::new('custom-bo/js/menu/index-list-menu.js?v=' . $this->versioning)->onlyOnIndex());
    }

    public function configureActions(Actions $actions): Actions
    {
        $mainMenu = Action::new('mainMenu', 'Menu principal', 'fa-solid fa-bars')
            ->linkToRoute('index_menu')
            ->createAsGlobalAction();
        return $actions
            ->reorder(Crud::PAGE_INDEX, [Action::EDIT])
            ->remove(Crud::PAGE_INDEX, Action::DELETE)
            ->update(Crud::PAGE_INDEX, Action::EDIT, function (Action $action) {
                return $action->setIcon('fa fa-edit');
            })
            ->add(Crud::PAGE_INDEX, $mainMenu);
    }

    public function configureCrud(Crud $crud): Crud
    {

        $crud
            ->overrideTemplate('crud/new', 'bundles/EasyAdminBundle/crud/menu/crud_new_custom.html.twig')
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/menu/crud_edit_custom.html.twig')
            ->overrideTemplate('crud/index', 'bundles/EasyAdminBundle/crud/menu/crud_index_custom.html.twig')
            ->setEntityLabelInPlural('Créer une page')
            ->setEntityLabelInSingular('une page')
            ->setPageTitle("index", "Toutes les pages")
            ->setPageTitle("new", "Créer une page")
            ->setPageTitle("edit", "Modifier une page")
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig');

        return $crud;
    }


    public function configureFields(string $pageName): iterable
    {
        $fields = [
            FormField::addTab('Informations Générales'),
            IdField::new('id')
                ->hideOnForm(),
            ChoiceField::new('parentId', 'Parent')
                ->setChoices($this->getSelectParents())
                ->autocomplete()
                ->setRequired(false)
                ->setColumns(12)
                ->setFormTypeOptions([
                    'attr' => ['placeholder' => 'Racine'], // Fixing the array structure
                ]),
            TextField::new('libelle', 'Titre (*)')->setRequired(true)->setColumns(12),
            SlugField::new('url', 'Url (*)')->setTargetFieldName('libelle')->setRequired(true)->setColumns(12)->onlyOnForms(),
            TextField::new('pageType', 'Type de page')->onlyOnIndex(),
            BooleanField::new('online', 'Online')->setRequired(false)->setColumns(12),
            TextareaField::new('citation', 'Sources documentaires')
                ->setFormType(CKEditorType::class)
                ->setColumns(12)->setRequired(false)
                ->onlyOnForms(),
            BooleanField::new('showSummary', 'Demander un résumé')
                ->setRequired(false)
                ->setColumns(12)
                ->onlyOnForms(),
            BooleanField::new('preserveSummary')
                ->setLabel('Conserver le résumé')
                ->setHelp('Si cette option est cochée, le résumé existant ne sera pas supprimé ni re-généré, automatiquement lorsque l’article est modifié.')
                ->onlyOnForms(),
            TextareaField::new('summary', 'Résumé')
                ->setFormType(CKEditorType::class)
                ->setColumns(12)->setRequired(false)
                ->onlyOnForms(),
            DateField::new('updatedAT', 'Dernière modification')->onlyOnIndex(),
            FormField::addTab('Seo')->onlyOnForms(),
            FormEmbdedField::new('metas', '')->onlyOnForms()->setCssClass('form-metas'),
            FormField::addTab(' Bannière'),
            // ChoiceField::new('positionImage', 'Emplacement de l\'image')->setChoices(PositionImageBanner::cases())
            //     ->autocomplete()->setRequired(false)
            //     ->setRequired(false)->setColumns(12)->onlyOnForms(),
            // ChoiceField::new('positionText', 'Emplacement du texte')
            //     ->setChoices(PostionTextBanner::cases())->autocomplete()->setRequired(false)->setColumns(12)->onlyOnForms(),
            ChoiceField::new('positionImage', 'Emplacement de l\'image')
                ->setChoices([
                    'plein' => ' ',
                    'Center' => 'bg-center',
                    'Droite' => 'bg-right',
                    'Gauche' => 'bg-left',
                ])
                ->autocomplete()
                ->setRequired(false)
                ->setRequired(false)
                ->setColumns(12)
                ->onlyOnForms(),
            ChoiceField::new('positionText', 'Emplacement du texte')
                ->setChoices([
                    'Centre' => 'text-position-center',
                    'Droite' => 'text-position-right',
                    'Gauche' => ' ',
                ])
                ->autocomplete()
                ->setRequired(false)
                ->setColumns(12)
                ->onlyOnForms(),
            TextField::new('titleBanner', 'Titre')->setRequired(false)->setColumns(12)->onlyOnForms(),
            TextareaField::new('descriptionBanner', 'Description')
                ->setFormType(CKEditorType::class)
                ->setColumns(12)
                ->setRequired(false)
                ->onlyOnForms(),
            // TextareaField::new('descriptionBanner', 'Description')->setRequired(false)->setColumns(12)->onlyOnForms(),
            TextField::new('coverImage', 'Image de couverture')->setRequired(false)->setColumns(12)->addCssClass('labelImageBanner')->onlyOnForms(),
            FormField::addTab('Contenu'),
            CollectionField::new('paragraphes', 'Paragraphes')
                ->addCssClass('translationsParent lmw-extend')
                ->setEntryType(ParagraphesPageType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions([
                    'entry_options' => [
                        'attr' => ['class' => 'box-paragraph']
                    ]
                ])
                ->setFormTypeOption('prototype_name', '__gy__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(true),
            TextField::new('actionBy')->setLabel('Action par')->hideOnForm(),
            TextField::new('currentActiveTab', 'CurrentTab')
                ->setFormTypeOptions([
                    'mapped' => false,
                ])
                ->addCssClass('CurrentActiveTab invisible')
                ->onlyOnForms(),
            FormField::addTab(' FAQ'),
            BooleanField::new('showBlocFaq', 'Afficher le bloc FAQ ?')->setRequired(false)->setColumns(12)->onlyOnForms(),
            TextField::new('titleBlocFaq', 'Titre Bloq FAQ')->setRequired(false)->setColumns(6)->onlyOnForms(),
            CollectionField::new('elementsBlocFaqs', 'Questions & Réponses')
                ->addCssClass('box-centents-glossaires')
                ->setEntryType(BlocFaqType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions([
                    'entry_options' => [
                        'attr' => ['class' => 'item-content-glossaire'],
                        'label' => false,
                    ]
                ])
                ->setFormTypeOption('prototype_name', '__faq__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(false),



        ];



        return $fields;
    }

    /**
     * *Display the menu list, that the id different 1 and the level different 6
     * @return array
     */
    private function getSelectParents(): array
    {
        $res = $this->pageRepository->getKeyValuePage();
        $parents = array();
        foreach ($res as $menu) {
            $parents[$menu['id'] . '-' . $menu['libelle']] = $menu['id'];
        }
        $parents = ['Racine' => '0', ...$parents];
        //  $parents = ["-- Choisir un parent --" => "----", 'Racine' => 'racine' , ...$parents];
        return $parents;
    }

    public function pagesTypes(): array
    {
        return [
            'Simple page' => null,
            'Non visible' => 'non_visible',
            'Portail' => 'portail',
            'Glossaire sommaire' => 'glossaire_sommaire',
            'Glossaire' => 'glossaire',
            'Mentions' => 'mentions',
            'Non scientifique' => 'non_scientifique',
        ];
    }

    public function BuildFormNewPage()
    {
        $form = $this->createForm(MenuType::class);
        return $this->render('/bundles/EasyAdminBundle/crud/menu/include/_form-modal-new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin_5AIC/main/menu', name: 'index_menu')]

    public function mainMenu()
    {
        return $this->render('bundles/EasyAdminBundle/crud/menu/index_menu.html.twig', []);
    }

    protected function getRedirectResponseAfterSave(AdminContext $context, string $action): RedirectResponse
    {
        $submitButtonName = $context->getRequest()->request->all()['ea']['newForm']['btn'] ?? null;
        $fromMainMenu = 'mainMenu' === $context->getRequest()->query->get('from');

        if ($fromMainMenu && Action::SAVE_AND_RETURN === $submitButtonName) {
            $url = $this->adminUrlGenerator
                ->setRoute('index_menu')
                ->generateUrl();

            return $this->redirect($url);
        }

        return parent::getRedirectResponseAfterSave($context, $action);
    }

    public function getbreadcrumbAtBo($parentId, $url)
    {
        $breadcrumb = $this->pagesServices->getBreadcrumbWithSlug($parentId, $url, true);
        return $this->render('bundles/EasyAdminBundle/crud/menu/include/__breadcrumb.html.twig', ['breadcrumb' => $breadcrumb]);
    }

    //Info : just for change old url existant 

    #[Route('/admin_5AIC/checked/pages', name: 'checked_pages')]

    public function setFirstSlugForAllPages(): Response
    {
        $pages = $this->pageRepository->findAll();
        foreach ($pages as $page) {
            $page->setFirstSlug($this->menuService->getSlugPage($page->getParentId(), $page->getUrl()));
            $page->setSecondSlug($this->menuService->getSlugPage($page->getParentId(), $page->getUrl()));
            $this->entityManagerInterface->persist($page);
            $this->entityManagerInterface->flush();
        }
        return new Response(
            'Good'
        );
    }

    /**
     * *Info: use this route for update only pages localisation 
     */
    #[Route('/admin_5AIC/update/banners', name: 'update_banner_pages')]

    public function updateTextBanner()
    {
        $menusPrin = $this->globalService->getMenuPrincipal();
        if (empty($menusPrin)) {
            return new Response('', 204);
        }
        foreach ($menusPrin as $key => $menu) {
            if ($key == 0) {
                if ($menu['has_children']) {
                    foreach ($menu['children'] as $m) {
                        $page = $this->pageRepository->find($m['id']);
                        if (!$page || count($page->getParagraphes()) > 0) {
                            continue;
                        }
                        $metas = $page->getMetas();
                        if (!$metas) {
                            continue;
                        }
                        $page->setDescriptionBanner($metas->getDescr());
                        $this->entityManagerInterface->persist($page);
                        $this->entityManagerInterface->flush();
                        $this->decoreteUpdateBannerPage($m);
                    }
                } else {
                    continue;
                }
            }
        }
        $url =
            $this->adminUrlGenerator
                ->setController(PageCrudController::class)
                ->setAction(Action::INDEX)
                ->generateUrl();
        return $this->redirect($url);
    }

    private function decoreteUpdateBannerPage($menu): void
    {
        if ($menu['has_children']) {
            foreach ($menu['children'] as $m) {
                $page = $this->pageRepository->find($m['id']);
                if (!$page || count($page->getParagraphes()) > 0) {
                    continue;
                }
                $metas = $page->getMetas();
                if (!$metas) {
                    continue;
                }
                $page->setDescriptionBanner($metas->getDescr());
                $this->entityManagerInterface->persist($page);
                $this->entityManagerInterface->flush();
                $this->decoreteUpdateBannerPage($m);
            }
        }
    }

    #[Route('/admin_5AIC/pdf', name: 'pdf_page')]

    public function showPdf(): Response
    {
        $p = $this->paragraphesPageRepository->find(988);
        if (!$p || !$p->getMenu()) {
            throw $this->createNotFoundException('Paragraphe ou page introuvable.');
        }

        $modelPdf = $_ENV['MODEL_PDF'] ?? null;
        if (!$modelPdf) {
            throw $this->createNotFoundException('Modèle PDF non configuré.');
        }

        $data = [];
        $data['images'] = [];
        $data['imageLogo']['mimeType'] = '';
        $data['imageLogo']['base64Image'] = '';
        $data['titlePage'] = $p->getMenu()->getLibelle();
        $data['urlPage'] = $p->getMenu()->getUrl();
        $data['idParag'] = $p->getId();
        $data['titleParag'] = $p->getTitle();
        $data['lastParag'] = '';
        $data['sourcePage'] = '';
        $data['contenu'] = str_replace('text-align: justify;', 'text-align: left;', $p->getText());
        return $this->render($modelPdf, ['data' => $data]);
    }
}
