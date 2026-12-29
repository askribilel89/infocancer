<?php

namespace App\Controller\Backend;

use App\Entity\Glossary;
use App\Form\ContentGlossaryType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class GlossaryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Glossary::class;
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
            ->addJsFile(Asset::new('custom-bo/js/glossary/tabs-seo.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/glossary/tabs-content.js')->onlyOnForms())
            ->addJsFile(Asset::new('custom-bo/js/glossary/tabs-content-edit.js')->onlyWhenUpdating());
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->overrideTemplate('crud/new', 'bundles/EasyAdminBundle/crud/glossary/crud_new_custom.html.twig')
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/glossary/crud_edit_custom.html.twig')
            ->setEntityLabelInPlural(' une page glossaire')
            ->setEntityLabelInSingular(' une page glossaire')
            ->setPageTitle("index", "Toutes les pages glossaire")
            ->setPageTitle("new", "Créer une page glossaire")
            ->setPageTitle("edit", "Modifier une page glossaire")
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig');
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
            TextField::new('pathImage', 'Image (1200 x 630 px)')->setRequired(false)->setColumns(12)->setCssClass('inputUrlImageGlossaire')->hideOnIndex(),
            FormField::addTab('Contenu')->onlyOnForms(),
            CollectionField::new('contents', 'Paragraphes')
                ->addCssClass('box-centents-glossaires')
                ->setEntryType(ContentGlossaryType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions(['entry_options' => [
                    'attr' => ['class' => 'item-content-glossaire']
                ]])
                ->setFormTypeOption('prototype_name', '__gy__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(false),
            DateTimeField::new('updatedAt', 'Date de modification')->hideOnForm(),

        ];
    }
}
