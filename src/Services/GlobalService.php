<?php

namespace App\Services;

use App\Repository\PageRepository;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RequestStack;

class GlobalService
{

    public function __construct(
        private SettingsService $settingsService,
        private CmsService $cmsService,
        private HomeService $homeService,
        private MenuService $menuService,
        private PageRepository $pageRepository,
        private RequestStack $requestStack
    ) {
    }

    /**
     * *Get settings is info the footer
     * *Get list pages cms (contact , glossaire, mention legale , ...)
     * *Get InfoPage Home and banner
     */
    public function getInfosHomePage()
    {
        $result = [];
        $keyToRemove = 'contact';
        $settings = $this->settingsService->getSettings();
        $PagesCms = $this->cmsService->getCmsIsOnlineAndByLibelleAndByOrderContent();
        $pagesResultCms = $this->cmsService->groupedPageCmsArrayContactAndOtherArrayNextPages($PagesCms);
        if (array_key_exists($keyToRemove, $pagesResultCms)) {
            $result['infoPageContact'] = $pagesResultCms['contact'];
            unset($pagesResultCms[$keyToRemove]);
        } else {
            $result['infoPageContact'] = [];
        }
        $result['settings'] = $settings;
        $result['PagesCms'] = $pagesResultCms;
        return $result;
    }

    public function getLastPosts()
    {
        $infosLastposts = [];
        $lastDateOfLastPost = null;
        $infoPage = $this->homeService->getInfoHome();
        $lastPosts = $this->menuService->getLastPostsOfPageIsOnlineOrderByLastModifDescAndOrderByPargs(3);
        if (!empty($lastPosts)) {
            $slugLastPosts = $this->menuService->getSlugMenuFromChildToFirstParentAndCombinesByslach($lastPosts, null);
            $infosLastposts = $this->menuService->getInfoLastPostAndAddSlug($slugLastPosts);
            $lastDateOfLastPost = $this->homeService->formterLastUpdate(reset($slugLastPosts)['lastModif']);
        }
        return [
            'infosLastposts' => $infosLastposts,
            'lastDateOfLastPost' => $lastDateOfLastPost,
        ];
    }

    // public function getMenuPrincipal($limtLevel)
    // {
    //     //   $limtLevel = 4;
    //     $levelParent = 1;
    //     $menus = [];
    //     $ids = $this->menuService->getIdsParentsIsOnlineAndNotParentIdAndWithOrder();
    //     if (!empty($ids)) {
    //         foreach ($ids as $parentId) {
    //             $menus[] = $this->menuService->structuredMenus($parentId, $limtLevel, $levelParent, null);
    //         }
    //     }
    //     return $menus;
    // }

    public function getMenuPrincipal()
    {
        $currentPath = $this->requestStack->getCurrentRequest()->getPathInfo();

        $menu_array = [];
        $parents =
            $this->pageRepository->findBy(
                ['parentId' => '0', 'online' => 1],
                ['ordre' => 'ASC']
            );

        foreach ($parents as $parent) {
            $parent_id = $parent->getId();
            $parent_label = $parent->getLibelle();
            $parent_slug = '/' . $parent->getUrl();
            $item_level = $parent->getLevel();


            if (strpos($currentPath, $parent_slug) !== false) {
                $parent_active = true;
            } else {
                $parent_active = false;
            }

            $childrenQuery = $this->pageRepository->findBy(
                ['parentId' => $parent_id, 'online' => 1],
                ['ordre' => 'ASC']
            );

            if ($childrenQuery) {
                $has_children = true;
                $children = $this->getDecoratedChildren($childrenQuery, $parent_slug);
            } else {
                $has_children = false;
                $children = null;
            }

            $menu_array[] = [
                'id' => $parent_id,
                'label' => $parent_label,
                'slug' => $parent_slug,
                'level' => $item_level,
                'is_active' => $parent_active,
                'has_children' => $has_children,
                'children' => $children
            ];
        }

        return $menu_array;
    }

    public function getchildrenToPageEdite($parentId)
    {
        $currentPath = $this->requestStack->getCurrentRequest()->getPathInfo();

        $menu_array = [];
        $parents =
            $this->pageRepository->findBy(
                ['parentId' => $parentId, 'online' => 1],
                ['ordre' => 'ASC']
            );

        foreach ($parents as $parent) {
            $parent_id = $parent->getId();
            $parent_label = $parent->getLibelle();
            $parent_slug = '/' . $parent->getUrl();
            $item_level = $parent->getLevel();


            if (strpos($currentPath, $parent_slug) !== false) {
                $parent_active = true;
            } else {
                $parent_active = false;
            }

            $childrenQuery = $this->pageRepository->findBy(
                ['parentId' => $parent_id, 'online' => 1],
                ['ordre' => 'ASC']
            );

            if ($childrenQuery) {
                $has_children = true;
                $children = $this->getDecoratedChildren($childrenQuery, $parent_slug);
            } else {
                $has_children = false;
                $children = null;
            }

            $menu_array[] = [
                'id' => $parent_id,
                'label' => $parent_label,
                'slug' => $parent_slug,
                'level' => $item_level,
                'is_active' => $parent_active,
                'has_children' => $has_children,
                'children' => $children
            ];
        }

        return $menu_array;
    }

    public function getDecoratedChildren($query, $parent_slug)
    {
        $children_array = null;

        foreach ($query as $item) {
            $item_id = $item->getId();
            $item_label = $item->getLibelle();
            $item_slug = $parent_slug . '/' . $item->getUrl();
            $item_level = $item->getLevel();
            $item_parentId = $item->getParentId();

            if ($item_level <= 4) {
                $childrenQuery = $this->pageRepository->findBy(
                    ['parentId' => $item_id, 'online' => 1],
                    ['ordre' => 'ASC']
                );
            } else {
                $childrenQuery = null;
            }

            if ($childrenQuery) {
                $has_children = true;
                $children = $this->getDecoratedChildren($childrenQuery, $item_slug);
            } else {
                $has_children = false;
                $children = null;
            }

            $children_array[] = [
                'id' => $item_id,
                'label' => $item_label,
                'slug' => $item_slug,
                'level' => $item_level,
                'parentId' => $item_parentId,
                'has_children' => $has_children,
                'children' => $children,

            ];
        }

        return $children_array;
    }

    public function getAllPagesCms()
    {
        $result = [];
        $PagesCms = $this->cmsService->getCmsIsOnlineAndByLibelleAndByOrderContent();
        $pagesResultCms = $this->cmsService->groupedPageCmsArrayContactAndOtherArrayNextPages($PagesCms);
        $result['PagesCms'] = $pagesResultCms;
        return $result;
    }

    public function getLastDateOfNews()
    {
        $res = [
            'lastModif' => null,
            'author' => null
        ];
        $lastPosts = $this->pageRepository->findLastPostsOfPageIsonlineOrderByLastModifDescAndOrderByPargsAndInfoUser(3);
        if ($lastPosts) {
            $res['lastModif'] = $lastPosts[0]['lastModif'];
            $res['author'] = $lastPosts[0]['actionBy'] ? $lastPosts[0]['actionBy']['firstName'] . ' ' . $lastPosts[0]['actionBy']['lastName'] : '';
        }
        return $res;
    }
}
