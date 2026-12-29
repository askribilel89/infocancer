<?php

namespace App\EasyAdmin;

use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Action\ActionsExtensionInterface;

/**
 * Uniformise les icônes FontAwesome des actions dans les dropdowns de liste.
 */
class CrudActionsExtension implements ActionsExtensionInterface
{
    private const INDEX_ACTION_ICONS = [
        Action::EDIT => 'fa fa-edit',
        Action::DELETE => 'fa fa-trash',
        Action::DETAIL => 'fa fa-eye',
        'consulter_index' => 'fa fa-eye',
        'consulter_edit' => 'fa fa-eye',
    ];

    public function supports(AdminContext $context): bool
    {
        return null !== $context->getCrud();
    }

    public function extend(Actions $actions, AdminContext $context): void
    {
        foreach (self::INDEX_ACTION_ICONS as $actionName => $icon) {
            $this->updateActionIfExists($actions, Crud::PAGE_INDEX, $actionName, function (Action $action) use ($actionName, $icon) {
                $action = $action->setIcon($icon);

                if (Action::DELETE === $actionName) {
                    $action->addCssClass('text-danger');
                }

                return $action;
            });
        }
    }

    private function updateActionIfExists(Actions $actions, string $pageName, string $actionName, callable $callback): void
    {
        try {
            $actions->update($pageName, $actionName, $callback);
        } catch (\InvalidArgumentException) {
            // L'action n'existe pas sur cette page / ce CRUD.
        }
    }
}
