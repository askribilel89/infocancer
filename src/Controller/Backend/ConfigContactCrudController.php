<?php

namespace App\Controller\Backend;

use App\Entity\ConfigContact;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;

class ConfigContactCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ConfigContact::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInPlural(' un sujet')
            ->setEntityLabelInSingular(' un sujet')
            ->setPageTitle("index", "Sujets")
            ->setPageTitle("new", "Ajouter un sujet")
            ->setPageTitle("edit", "Modifier un sujet")
            ->addFormTheme('@FOSCKEditor/Form/ckeditor_widget.html.twig')
            ->addFormTheme('@FMElfinder/Form/elfinder_widget.html.twig');
    }


    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->hideOnForm(),
            TextField::new('title', 'Titre du sujet')->setRequired(true)->setColumns(12),
            TextField::new('emails', 'E-mails')->setRequired(true)->setColumns(12)->setHelp('Ecrivez un ou plusieurs e-mails et séparez-les par "<b>virgule</b>"'),
            BooleanField::new('status', 'Statut'),
        ];
    }
}
