<?php

namespace App\Controller\Backend;

use App\Entity\LibRedirect;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Vich\UploaderBundle\Form\Type\VichImageType;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use Vich\UploaderBundle\Form\Type\VichFileType;
use Symfony\Component\Validator\Constraints\File;


class LibRedirectCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return LibRedirect::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->remove(Crud::PAGE_INDEX, Action::EDIT)
            ->update(Crud::PAGE_INDEX, Action::NEW , function (Action $action) {
                return $action->setLabel('Importer un fichier');
            })
        ;
    }

    public function configureCrud(Crud $crud): Crud
    {
        $crud
            ->setEntityLabelInPlural(' un fichier ')
            ->setEntityLabelInSingular(' un fichier ')
            ->setPageTitle("index", "Tous les fichiers de redirections")
            ->setPageTitle("new", "Importer un fichier")
        ;
        return $crud;
    }

    public function configureFields(string $pageName): iterable
    {
        return [

            IdField::new('id')->onlyOnIndex(),
            TextField::new('file')
                ->setLabel('Nom de fichier')
                ->onlyOnIndex(),
            Field::new('pathFile', '')
            ->hideOnIndex()
            ->setFormType(VichFileType::class)
            ->setFormTypeOptions([
                'help' => "Seuls les fichiers au format XLSX sont acceptés.",
                'label' => false,
                'constraints' => [
                    new File([
                            'mimeTypes' => [
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            ],
                            'mimeTypesMessage' => "Seuls les fichiers au format XLSX sont acceptés.",
                        ]),
                ],
            ]),
            DateField::new('createdAt', 'Ajoutée le')->onlyOnIndex(),
        ];
    }
}