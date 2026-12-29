<?php

namespace App\Controller\Backend;

use App\Entity\Home;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;


class HomeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Home::class;
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addCssFile('bundles/fmelfinder/css/elfinder.min.css')
            ->addCssFile('bundles/fmelfinder/css/theme.css')
            ->addJsFile('bundles/fmelfinder/js/elfinder.min.js')
            ->addJsFile('bundles/fmelfinder/js/i18n/elfinder.fr.js')
            ->addCssFile('custom-bo/css/elFinder/elFinder.css')
            ->addJsFile('custom-bo/js/functions/fun_elefinder.js')
            ->addJsFile('custom-bo/js/home/form-home.js');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/home/edit.html.twig')
            ->setEntityLabelInPlural('Accueil')
            ->setEntityLabelInSingular('page d\'accueil')
            ->setPageTitle('index', 'Infocancer - Administration Page d\'accueil')
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig');
    }
    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->remove(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN);
    }



    public function configureFields(string $pageName): iterable
    {
        return [
            FormField::addTab(' Seo'),
            IdField::new('id')
                ->hideOnForm(),
            TextField::new('metaTitle', 'Titre (65 caractères)')->setRequired(true)->setColumns(12),
            TextField::new('metaDescription', 'Description (160 caractères)')->setRequired(true)->setColumns(12),
            TextField::new('imageSeo', 'Image (1200 x 630 px)')->setRequired(false)->setColumns(12)->addCssClass('ImageSeo'),
            FormField::addTab('Informations Générales'),
            TextareaField::new('title', 'Texte de bannière')->setRequired(true)->setColumns(12),
            TextField::new('bannerPhoto', 'Image de bannière')->setRequired(false)->setColumns(12)->setCssClass('bannerPhoto'),
        ];
    }
}
