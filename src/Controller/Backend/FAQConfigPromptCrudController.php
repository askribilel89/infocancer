<?php

namespace App\Controller\Backend;

use App\Entity\FAQConfigPrompt;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class FAQConfigPromptCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return FAQConfigPrompt::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setEntityLabelInSingular('Instructions');
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->remove(Crud::PAGE_EDIT, Action::SAVE_AND_RETURN);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextareaField::new('instructions', 'Assistant'),
            TextareaField::new('prompt'),
        ];
    }
}
