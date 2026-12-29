<?php

namespace App\Controller\Frontend\API;

use Exception;
use Twig\Environment;
use App\Services\MenuService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SiteMapController extends AbstractController
{
    public function __construct(private MenuService $menuService)
    {
    }

    #[Route('api/get/children', name: 'show-children-menu', options: ['expose' => 'true'])]
    public function showChildrenForMenu(Request $request, Environment $twig)
    {
        $limtLevel = 6;
        $levelParent = 1;
        $parentId = json_decode($request->getContent(), true)['id'];
        $menus[] = $this->menuService->structuredMenus($parentId, $limtLevel, $levelParent, null);
        $content = $twig->render('Frontend/Pages/sitemap/include/__list_children.html.twig', [
            'menuPrincipale' => $menus,
        ]);
        return new JsonResponse(['content' => $content]);
    }
}
