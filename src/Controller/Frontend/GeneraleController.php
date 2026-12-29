<?php

namespace App\Controller\Frontend;

use App\Controller\Backend\CmsCrudController;
use Exception;
use App\Form\ContactType;
use App\Services\HomeService;
use App\Services\MenuService;
use App\Repository\CmsRepository;
use App\Repository\GlossaryRepository;
use App\Repository\SettingsRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class GeneraleController extends AbstractController
{
    public function __construct()
    {
    }
    public function getRouteEditBo($adminUrlGenerator, $controlleur, $id)
    {
        return  $adminUrlGenerator
            ->setController($controlleur)
            ->setAction(Action::EDIT)
            ->setEntityId($id)
            ->generateUrl();
    }
}
