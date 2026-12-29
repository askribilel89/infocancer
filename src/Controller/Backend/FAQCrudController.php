<?php

namespace App\Controller\Backend;

use App\Entity\FAQ;
use App\Form\FaqItemType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class FAQCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return FAQ::class;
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
            ->addJsFile(Asset::new('custom-bo/js/faq/tabs-seo.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/faq/tabs-content.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/faq/tabs-content-edit.js')->onlyWhenUpdating());
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        $consulterIndex = Action::new('consulter_index', 'Consulter', 'fa fa-eye')
            ->linkToUrl(fn (FAQ $e) => $this->generateUrl('faq_page', [
                'id' => $e->getId(),
                'slug' => $e->getSlug(),
            ]))
            ->setHtmlAttributes(['target' => '_blank']);

        $consulterEdit = Action::new('consulter_edit', 'Consulter', 'fa fa-eye')
            ->linkToUrl(fn (FAQ $e) => $this->generateUrl('faq_page', [
                'id' => $e->getId(),
                'slug' => $e->getSlug(),
            ]))
            ->setHtmlAttributes(['target' => '_blank']);

        return $actions
            ->add(Crud::PAGE_INDEX,  $consulterIndex)
            ->add(Crud::PAGE_DETAIL, $consulterIndex)
            ->add(Crud::PAGE_EDIT,   $consulterEdit)

            // ordre dans le menu de la liste
            ->reorder(Crud::PAGE_INDEX, [Action::EDIT, 'consulter_index', Action::DELETE]);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            FormField::addTab('Informations Générales'),
            IdField::new('id')->hideOnForm(),
            TextField::new('title', 'Titre')->setRequired(true)->setColumns(12),
            SlugField::new('slug')->setTargetFieldName('title')->setRequired(true)->setColumns(12)->onlyOnForms(),
            AssociationField::new('sources', 'Sources')
                ->setFormTypeOptions([
                    'by_reference' => false, // toujours pour ManyToMany
                ])
                ->autocomplete() // ← active l’autocomplete multiple
                ->onlyOnForms(),
            BooleanField::new('status', 'Online'),
            FormField::addTab('Seo')->onlyOnForms(),
            TextField::new('metaTitle', 'metaTitle (65 caractères)')->setRequired(true)->setColumns(12)->hideOnIndex(),
            TextareaField::new('metaDescription', 'metaDescription (160 caractères)')->setRequired(false)->setColumns(12)->hideOnIndex(),
            TextField::new('ogImage', 'OG Image (1200 x 630 px)')->setRequired(false)->setColumns(12)->setCssClass('inputUrlImageFAQ')->hideOnIndex(),
            FormField::addTab('Contenu'),
            CollectionField::new('items', 'Questions & Réponses')
                ->addCssClass('box-centents-glossaires')
                ->setEntryType(FaqItemType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions([
                    'entry_options' => [
                        'attr' => ['class' => 'item-content-glossaire']
                    ]
                ])
                ->setFormTypeOption('prototype_name', '__gy__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(false),
            DateTimeField::new('createdAt', 'Date de création')->onlyOnIndex(),
            DateTimeField::new('updatedAt', 'Date de modification')->onlyOnIndex(),
        ];
    }
}
