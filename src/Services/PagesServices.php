<?php

namespace App\Services;

use App\Entity\Page;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PagesServices
{
    public function __construct(private MenuService $menuService)
    {
    }

    /**
     * *The menu is a left to max level 5
     */
    public function getInfosPageAndMenus(string $url)
    {
        $res = [];
        $limitLevel = 5; //todo change limitLevel
        //verif if exist page with url or non 
        $page = $this->menuService->checkIfExistPageWithUrlAndGetInfos($url);

        if (!empty($page) && $page[0]) {
            $res = $page[0];
            $menus = $this->menuService->structuredMenus($page[0]['id'], $limitLevel, $page[0]['level'], null);

            if (!(empty($menus))) {
                $res = array_merge($menus['parent'], $page[0]);
            }
        }
        return $res;
    }

    public function getBreadcrumbWithSlug($parentId, $url, ?string $from)
    {
        return  $this->menuService->structuredBreadcrumbWithParentId($parentId, $url, $from);
    }
    public function getPageFromUrl($url, ?string $from)
    {
        $links = explode("/", $url); //explode link (url)
        $length = count($links);

        if ($length && $length >= 2) {
            $i = 0;
            while ($i < $length) {
                $page = $links[$i];
                $icmenu = $this->menuService->getMenusByUrl($page); // error bug //todo change 
                if ($icmenu == NULL) {
                    throw new NotFoundHttpException('Page does not exist');
                }
                if ($i == 0) {
                    //get children With parentId
                    $pages = $this->menuService->getChildrenIsOnlineWithParentId($icmenu[0]['id'], $from);
                }
                if ($i == $length - 1) { //if happened a last $page (link) /example
                    break;
                }
                foreach ($pages as $pag) {
                    if ($pag['url'] == $links[$i + 1]) {
                        $id = $pag['id'];
                        $pages = $this->menuService->getChildrenIsOnlineWithParentId($id, $from);
                    }
                }
                $i = $i + 1;
            }
            $icmenu = $this->menuService->getMenuById($id);
        } else {
            $icmenu = $this->menuService->getMenusByUrl($links[0]);
            $icmenu = $icmenu[0];
        }
        //new code 
        if ($icmenu instanceof Page) {
            $infoPagesAndMenus = $this->menuService->checkIfExistPageWithUrlAndGetInfos($icmenu->getUrl());
            $parentIdIcMenu = $icmenu->getParentId();
        } else {
            $infoPagesAndMenus = $this->menuService->checkIfExistPageWithUrlAndGetInfos($icmenu['url']);
            $parentIdIcMenu = $icmenu['parentId'];
        }
        $currentPage = [];

        foreach ($infoPagesAndMenus as $infoPage) {
            if ($infoPage['parentId'] == $parentIdIcMenu) {
                $currentPage[] = $infoPage;
            }
        }
        $res = [];
        if (!empty($currentPage) && $currentPage[0]) {
            $res = $currentPage[0];
            $m = $this->menuService->structuredMenus($currentPage[0]['id'], 6, $currentPage[0]['level'], $from);  // change 25/08/2023 5 to 6
            if (!(empty($m))) {
                $res = array_merge($m['parent'], $currentPage[0]);
            }
        }
        return $res;
    }
}
