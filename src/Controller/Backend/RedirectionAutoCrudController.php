<?php

namespace App\Controller\Backend;

use App\Entity\RedirectionAuto;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use EasyCorp\Bundle\EasyAdminBundle\Orm\EntityRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;

class RedirectionAutoCrudController extends AbstractCrudController
{
    public function __construct(
        private EntityRepository $entityRepository
    ) {
    }


    public static function getEntityFqcn(): string
    {
        return RedirectionAuto::class;
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addJsFile('custom-bo/js/redirectAuto/redirect.js');
    }

/*     public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        $response = $this->entityRepository->createQueryBuilder($searchDto, $entityDto, $fields, $filters);

        $response->andWhere($response->expr()->orX(
            $response->expr()->isNotNull('entity.addedFrom'),
        ));
        return $response;
    } */


    public function configureCrud(Crud $crud): Crud
    {
        $crud
            ->overrideTemplate('crud/index', 'bundles/EasyAdminBundle/crud/redirectAuto/custom_index.html.twig')
            ->overrideTemplate('crud/new', 'bundles/EasyAdminBundle/crud/redirectAuto/new_custom.html.twig')
            ->overrideTemplate('crud/edit', 'bundles/EasyAdminBundle/crud/redirectAuto/edit_custom.html.twig')
            ->setEntityLabelInPlural(' une redirection ')
            ->setEntityLabelInSingular(' une redirection ')
            ->setPageTitle('new', 'Ajouter une redirection')
            ->setPageTitle('index', 'Toutes les redirections des pages')
            ->setPageTitle('edit', 'Modifier une redirection');

        return $crud;
    }

    public function configureActions(Actions $actions): Actions
    {



        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->remove(Crud::PAGE_INDEX, Action::DELETE)
            ->remove(Crud::PAGE_DETAIL, Action::DELETE)
            ->remove(Crud::PAGE_INDEX, Action::EDIT)
            ->remove(Crud::PAGE_DETAIL, Action::EDIT)
            ->remove(Crud::PAGE_INDEX, Action::NEW)
  /*           ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action
                    ->setLabel('Ajouter une redirection');
            }) */
            ;
    }

    public function configureFields(string $pageName): iterable
    {

        $fields = [
            IdField::new('id')
                ->hideOnForm(),

            UrlField::new('oldUrl', 'Ancienne URL')->setTemplatePath('bundles/EasyAdminBundle/crud/redirectAuto/Field/redirection_auto_url.html.twig'),
            UrlField::new('newUrl', 'Nouvelle URL')->setTemplatePath('bundles/EasyAdminBundle/crud/redirectAuto/Field/redirection_auto_url.html.twig'),
            TextField::new('oldUrl', 'Ancienne URL')->setRequired(true)->setColumns(12)->onlyOnForms(),
            TextField::new('newUrl', 'Nouvelle URL')->setRequired(true)->setColumns(12)->onlyOnForms(),
            DateField::new('createdAt', 'Ajoutée le')->onlyOnIndex(),
            DateField::new('updatedAt', 'Modifiée le')->onlyOnIndex()

        ];
        return $fields;
    }



    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
