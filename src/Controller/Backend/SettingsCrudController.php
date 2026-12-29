<?php

namespace App\Controller\Backend;

use App\Entity\Page;
use App\Entity\Settings;
use App\Form\MenuFooterType;
use App\Form\MenuSelectionType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;


class SettingsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Settings::class;
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addCssFile('bundles/fmelfinder/css/elfinder.min.css')
            ->addCssFile('bundles/fmelfinder/css/theme.css')
            ->addCssFile('custom-bo/js/biblio/toastr/css/toastr.min.css')
            ->addJsFile('bundles/fmelfinder/js/elfinder.min.js')
            ->addJsFile('bundles/fmelfinder/js/i18n/elfinder.fr.js')
            ->addCssFile('custom-bo/css/elFinder/elFinder.css')
            ->addJsFile('custom-bo/js/biblio/toastr/js/toastr.min.js')
            ->addJsFile('custom-bo/js/biblio/Sortable.min.js')
            ->addJsFile('custom-bo/js/functions/fun_elefinder.js')
            ->addJsFile('custom-bo/js/settings/form-settings.js')
            ->addJsFile('custom-bo/js/settings/menuFooter.js');
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/settings/edit.html.twig')
            ->setEntityLabelInPlural('Configuration du théme')
            ->setEntityLabelInSingular('Configuration du théme')
            ->setPageTitle("edit", "Configuration du théme")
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

            //Todo remove this
    /*         FormField::addFieldset(' Ajouter un menu')->collapsible(),
            CollectionField::new('menusFooter', 'Menu')
                ->addCssClass('translationsParent lmw-extend')
                ->setEntryType(MenuFooterType::class)
                ->setFormTypeOption('prototype', true)
                ->setFormTypeOption('allow_add', true)
                ->setFormTypeOption('allow_delete', true)
                ->setFormTypeOption('delete_empty', true)
                ->setFormTypeOption('by_reference', false)
                ->setFormTypeOptions(['entry_options' => [
                    'attr' => ['class' => 'box-pages']
                ]])
                ->setFormTypeOption('prototype_name', '__gy__')
                ->setColumns(12)
                ->onlyOnForms()->setRequired(true),  */
            FormField::addFieldset('Bandeau Cookies')->collapsible(),
            TextareaField::new('cookieDescription', 'Description')
                ->setFormType(CKEditorType::class)
                ->setColumns(12)->setRequired(false),
            TextField::new('cookieLink', 'Libellé du Bouton')->setColumns(6)->setRequired(false),
            TextField::new('cookieButton', 'Libellé')->setColumns(6)->setRequired(false),
            FormField::addFieldset('Bas de page')->collapsible(),
            IdField::new('id')->onlyOnIndex(),
            TextField::new('altImageOne',  'alt image 1')->setColumns(12)->setRequired(false)->addCssClass(''),
            TextField::new('linkImageOne',  'Url image 1')->setColumns(12)->setRequired(false)->addCssClass(''),
            TextField::new('logoOne',  'Image 1')->setColumns(12)->setRequired(false)->addCssClass('LogoOne'),
            TextField::new('altImageTwo',  'alt imagTwo')->setColumns(22)->setRequired(false)->addCssClass(''),
            TextField::new('linkImageTwo',  'Url imagTwo')->setColumns(22)->setRequired(false)->addCssClass(''),
            TextField::new('logoTwo',  'Image 2')->setColumns(12)->setRequired(false)->addCssClass('LogoTwo'),
            UrlField::new('linkFb', 'Lien facebook')->setColumns(12)->setRequired(false),
            UrlField::new('linkInstagram', 'Lien instagram')->setColumns(12)->setRequired(false),
            UrlField::new('linkTwitter', 'Lien twitter')->setColumns(12)->setRequired(false),
            UrlField::new('LinkToHelp', 'Liens pour vous aider')->setColumns(12)->setRequired(true),
            TextareaField::new('footerDescription', 'Description')
                ->setFormType(CKEditorType::class)
                ->setColumns(12)->setRequired(false),
            FormField::addFieldset('Contact')->collapsible(),
            TextareaField::new('sentenceChecked', 'Phrase à cocher')
                ->setFormType(TextareaType::class)
                ->setColumns(12)->setRequired(false)->setHelp(''),
            TextareaField::new('sentenceFormContact', 'Texte bas de page ')
                ->setFormType(TextareaType::class)
                ->setColumns(12)->setRequired(false)->setHelp(''),
            FormField::addFieldset('Page FAQ')->collapsible(),
            TextField::new('faqTitle', 'Titre')->setColumns(12),
            TextareaField::new('faqDescription', 'Description')->setColumns(12),
            TextField::new('faqMetaTitle', 'Meta Title')->setColumns(12),
            TextareaField::new('faqMetaDescription', 'Meta Description')->setColumns(12),
            FormField::addFieldset('Génération FAQ des pages scientifiques')->collapsible(),
            TextareaField::new('faqGenerationPrompt', 'Prompt de génération FAQ')
                ->setFormType(TextareaType::class)
                ->setNumOfRows(22)
                ->setColumns(12)
                ->setRequired(false),
        ];
    }
}
