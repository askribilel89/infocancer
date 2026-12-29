<?php

namespace App\Controller\Backend;

use App\Entity\Cms;
use App\Entity\ContentCms;
use App\Form\ContentCmsType;
use App\Repository\CmsRepository;
use Symfony\Component\HttpFoundation\Request;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use Symfony\Component\HttpFoundation\RequestStack;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class CmsCrudController extends AbstractCrudController
{
    public function __construct(private RequestStack $requestStack, private CmsRepository $cmsRepository)
    {
    }

    public function getDataInfoCms()
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return null;
        }

        $action = $request->query->get('crudAction');
        if ($action == Action::EDIT) {
            $entityId = $request->query->get('entityId');
            if (!$entityId) {
                return null;
            }

            return $this->cmsRepository->find($entityId);
        }

        return null;
    }

    public static function getEntityFqcn(): string
    {
        return Cms::class;
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addCssFile('bundles/fmelfinder/css/elfinder.min.css')
            ->addCssFile('bundles/fmelfinder/css/theme.css')
            ->addJsFile('bundles/fmelfinder/js/elfinder.min.js')
            ->addJsFile('bundles/fmelfinder/js/i18n/elfinder.fr.js')
            ->addJsFile('custom-bo/js/biblio/Sortable.min.js')
            ->addCssFile('custom-bo/css/elFinder/elFinder.css')
            ->addJsFile('custom-bo/js/functions/fun_elefinder.js')
            ->addJsFile(Asset::new('custom-bo/js/cms/tabs-seo.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/cms/tabs-content.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/cms/tabs-content-edit.js')->onlyWhenUpdating());
    }

    public function configureCrud(Crud $crud): Crud
    {
        $libellePage = "";
        $pageCms = $this->getDataInfoCms();
        if ($pageCms) {
            $libellePage = $pageCms->getLibelle();
        }

        return $crud
            ->overrideTemplate('crud/new', 'bundles/EasyAdminBundle/crud/cms/crud_new_custom.html.twig')
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/cms/crud_edit_custom.html.twig')
            ->overrideTemplate('crud/index', 'bundles/EasyAdminBundle/crud/cms/index.html.twig')
            ->setEntityLabelInPlural(' un cms')
            ->setEntityLabelInSingular(' un cms')
            ->setPageTitle("index", "Toutes les pages CMS")
            ->setPageTitle("new", "Créer un cms")
            ->setPageTitle("edit", $libellePage)
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig');
    }

    public function configureActions(Actions $actions): Actions
    {
        $consulterIndex = Action::new('consulter_index', 'Consulter', 'fa fa-eye')
            ->linkToUrl(fn (Cms $e) => $this->generateUrl('cms_page', [
                'url' => $e->getUrl(),
            ]))
            ->setHtmlAttributes(['target' => '_blank']);

        $consulterEdit = Action::new('consulter_edit', 'Consulter', 'fa fa-eye')
            ->linkToUrl(fn (Cms $e) => $this->generateUrl('cms_page', [
                'url' => $e->getUrl(),
            ]))
            ->setHtmlAttributes(['target' => '_blank']);

        return $actions
            ->add(Crud::PAGE_INDEX, $consulterIndex)
            ->add(Crud::PAGE_DETAIL, $consulterIndex)
            ->add(Crud::PAGE_EDIT, $consulterEdit)
            ->reorder(Crud::PAGE_INDEX, [Action::EDIT, 'consulter_index', Action::DELETE]);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            FormField::addTab('Informations Générales'),
            IdField::new('id')
                ->hideOnForm(),
            TextField::new('libelle', 'Titre (*)')->setRequired(true)->setColumns(12),
            SlugField::new('url', 'Url (*)')->setTargetFieldName('libelle')->setRequired(true)->setColumns(12)->onlyOnForms(),
            BooleanField::new('online', 'Online')->setRequired(false)->setColumns(12),
            FormField::addTab('Seo')->onlyOnForms(),
            TextField::new('metaTitle', 'Titre (65 caractères)')->setRequired(true)->setColumns(12)->hideOnIndex(),
            TextareaField::new('metaDescription', 'Description (160 caractères)')->setRequired(false)->setColumns(12)->hideOnIndex(),
            TextField::new('pathImage', 'Image (1200 x 630 px)')->setRequired(false)->setColumns(12)->setCssClass('inputUrlImageCms')->hideOnIndex(),
            FormField::addTab('Contenu')->onlyOnForms(),
            CollectionField::new('contents', 'Paragraphes')
                ->addCssClass('box-centents-cms')
                ->setEntryType(ContentCmsType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions(['entry_options' => [
                    'attr' => ['class' => 'item-content-cms']
                ]])
                ->setFormTypeOption('prototype_name', '__gy__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(false),
            DateTimeField::new('updatedAt', 'Date de modification')->hideOnForm(),

        ];
    }
}
