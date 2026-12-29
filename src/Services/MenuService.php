<?php

namespace App\Services;

use DateTime;
use Exception;
use DOMDocument;
use SimpleXMLElement;
use App\Entity\Page;
use App\Helpers\CurrentUserHelper;
use App\Helpers\FilterContentParag;
use App\Repository\PageRepository;
use App\EventListener\SitemapSubscriber;
use App\EventSubscribe\HistorySubscribe;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ParagraphesPageRepository;
use App\Controller\Backend\PageCrudController;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;


class MenuService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AdminUrlGenerator $adminUrlGenerator,
        private PageRepository $pageRepository,
        private ParagraphesPageRepository $paragraphesPageRepository,
        private TranslatorInterface $translator,
        private SluggerInterface $slugger,
        private FilterContentParag $filterContentParag,
        private HistorySubscribe $historySubscribe,
        private CurrentUserHelper $currentUserHelper,

    ) {
    }

    public function getMenusTwig()
    {
        $menuLevelOne = $this->pageRepository->getMenuByLevelOne(1);
        $menuLevelTwo = $this->pageRepository->getMenuByLevelDiffOne(2);
        $menuLevelThree = $this->pageRepository->getMenuByLevelDiffOne(3);
        $menuLevelFour = $this->pageRepository->getMenuByLevelDiffOne(4);
        $menuLevelFive = $this->pageRepository->getMenuByLevelDiffOne(5);
        $menuLevelSix = $this->pageRepository->getMenuByLevelDiffOne(6);
        foreach ($menuLevelOne as $key => $m) {
            $menuLevelOne[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelOne[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelOne[$key] = [...$menuLevelOne[$key], $menuLevelOne[$key]["routerEditMenu"], $menuLevelOne[$key]["slug"]];
        }
        foreach ($menuLevelTwo as $key => $m) {
            $menuLevelTwo[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelTwo[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelTwo[$key] = [...$menuLevelTwo[$key], $menuLevelTwo[$key]["routerEditMenu"], $menuLevelTwo[$key]["slug"]];
        }
        foreach ($menuLevelThree as $key => $m) {
            $menuLevelThree[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelThree[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelThree[$key] = [...$menuLevelThree[$key], $menuLevelThree[$key]["routerEditMenu"], $menuLevelThree[$key]["slug"]];
        }
        foreach ($menuLevelFour as $key => $m) {
            $menuLevelFour[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelFour[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelFour[$key] = [...$menuLevelFour[$key], $menuLevelFour[$key]["routerEditMenu"], $menuLevelFour[$key]["slug"]];
        }
        foreach ($menuLevelFive as $key => $m) {
            $menuLevelFive[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelFive[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelFive[$key] = [...$menuLevelFive[$key], $menuLevelFive[$key]["routerEditMenu"], $menuLevelFive[$key]["slug"]];
        }
        foreach ($menuLevelSix as $key => $m) {
            $menuLevelSix[$key]["routerEditMenu"] = self::generateRouteEdit($m['id']);
            $menuLevelSix[$key]["slug"] = $this->getSlugPage($m['parentId'], $m['url']);
            $menuLevelSix[$key] = [...$menuLevelSix[$key], $menuLevelSix[$key]["routerEditMenu"], $menuLevelSix[$key]["slug"]];
        }
        $planingMenu =  [
            'childLevelOne' => $menuLevelOne ?? [],
            'childLevelTwo' => $menuLevelTwo  ?? [],
            'childLevelThree' => $menuLevelThree  ?? [],
            'childLevelFour' => $menuLevelFour  ?? [],
            'childLevelFive' => $menuLevelFive  ?? [],
            'childLevelSix' => $menuLevelSix ?? [],
        ];

        return $planingMenu;
    }

    public function getIdsParentsIsOnlineAndNotParentIdAndWithOrder()
    {
        return $this->pageRepository->findIdsParentsIsOnlineAndNotParentIdAndWithOrder();
    }

    public function getMenuItemsByLevel($level)
    {
        $data = $this->pageRepository->findMenuByLevel($level);
        return $data;
    }

    public function getAllMenusNotSv()
    {
        return $this->groupedMenusByLevelAndOrder($this->pageRepository->getAllMenusWithoutPageNS());
    }

    public function setOrderMenu(array $data)
    {
        $menus = $this->getMenuItemsByLevel($data['level']);
        $keys = array_keys($data['pages']);
        foreach ($menus as $menu) {
            if (in_array($menu->getId(), $keys)) {
                $menu->setOrdre($data['pages'][$menu->getId()]);
                $this->em->persist($menu);
                $this->em->flush();
                continue;
            }
        }
    }

    public function duplicateMenu($data)
    {
        $menu = $this->pageRepository->findById($data['perId']);
        $lastOrder = $this->pageRepository->findLastOrderMenuByLevel($data['level']);
        if (!$menu) {
            throw new Exception($this->translator->trans('aucun_menu_found'));
        }
        $nbrDuplicate = $this->pageRepository->getNbrDuplicateMenu($menu->getId())['nbrDuplicate'];
        $menuDuplicate = clone $menu;
        $menuDuplicate->setLibelle(self::duplicateLibelle($menu, $nbrDuplicate));
        $menuDuplicate->setUrl($this->slugger->slug($menuDuplicate->getLibelle())->lower());
        $menuDuplicate->setOnline(0);
        $menuDuplicate->setMetas(null);
        $menuDuplicate->setLastModif(null);
        $menuDuplicate->setUpdatedAt(null);
        $menuDuplicate->setPageType('simple');
        $menu->setCreatedAt(new \DateTime('now'));
        $menuDuplicate->setOrdre($lastOrder + 1);
        $menuDuplicate->setNbrDuplicate(0);
        $this->em->persist($menuDuplicate);
        //setnbrDuplicate menu
        $menu->setNbrDuplicate($nbrDuplicate + 1);
        $this->em->persist($menu);
        $currentUser = $this->currentUserHelper->getCurrentUser();
        //add save History
        $this->historySubscribe->saveHistory($currentUser, 'Duplicate page id ' . $menu->getId(), 'Page');

        $this->em->flush();


        return $menuDuplicate;
    }

    public function changeStatusPage($data)
    {
        $menu = $this->pageRepository->findById($data['perId']);
        if (!$menu) {
            throw new Exception($this->translator->trans('aucun_menu_found'));
        }
        $menu->setOnline(!$menu->isOnline());
        $this->em->persist($menu);
        $this->em->flush();
        $currentUser = $this->currentUserHelper->getCurrentUser();
        $this->historySubscribe->saveHistory($currentUser, 'Modification page id ' . $menu->getId(), 'Page');
        //change file siteMap
        self::regenerateSiteMapForPages($menu);
        self::updateLastModForFileXml();
        return $menu->isOnline();
    }

    public function getChildrenToUpdateAparentToRemove($data, $levelParent)
    {
        if (!empty($data)) {
            $parent = $this->getParentpageFromStructureMenu($data, $levelParent);
            if (!$parent) {
                throw new Exception($this->translator->trans('aucun_menu_found'));
            }
            $idChildrens = self::getIdsChildren($data);
            return ['idChildrens' => $idChildrens, 'parent' => $parent];
        }
        return null;
    }

    private function getParentpageFromStructureMenu($data, $levelParent)
    {
        $menu = $this->pageRepository->findById($data['parent']['id']);
        return $menu;
    }

    public function updateChildrenWhenRemoveParent($idsChildren)
    {
        return $this->pageRepository->updateManyPages($idsChildren);
    }

    private function getIdsChildren($data)
    {
        $ids = [];
        if (!empty($data['parent'])) {
            $ids = $this->extractIdsFromNestedChildren($data['parent']);
        }
        return $ids;
    }

    private function extractIdsFromNestedChildren($nestedArray)
    {
        $ids = array();

        if (isset($nestedArray['children']) && is_array($nestedArray['children'])) {
            foreach ($nestedArray['children'] as $child) {
                $ids[] = $child['id'];
                $childrenIds = self::extractIdsFromNestedChildren($child);
                $ids = array_merge($ids, $childrenIds);
            }
        }

        return $ids;
    }

    public function duplicateLibelle(Page $menu, int $nbrDuplicate)
    {
        return  $menu->getLibelle() . ' copie ' . $nbrDuplicate + 1;
    }

    public function addPageOrMenu($data)
    {
        $menu = new Page();
        $menu->setLevel((int)$data['levelValue']);
        $menu->setLibelle($data['libelleInput']);
        $menu->setUrl($data['urlInput']);
        $menu->setOnline($data['onlineInput']);
        $menu->setParentId($data['perIdValue']);
        $dateAction = new \DateTime();
        $menu->setCreatedAt($dateAction);
        $menu->setUpdatedAT($dateAction);
        $currentUser = $this->currentUserHelper->getCurrentUser();
        $menu->setActionBy($currentUser);
        $menu->setPageType('simple');
        $lastOrder = $this->pageRepository->findLastOrderMenuByLevel($data['levelValue']);
        if ($lastOrder === null) {
            $menu->setOrdre(0);
        } else {
            $menu->setOrdre($lastOrder + 1);
        }

        $this->em->persist($menu);
        $this->em->flush();
        //add save History
        $this->historySubscribe->saveHistory($currentUser, 'Ajout page id ' . $menu->getId(), 'Page');

        //change file siteMap
        self::regenerateSiteMapForPages($menu);
        self::updateLastModForFileXml();
        return $menu;
    }

    public function getLastPosts()
    {
        $res = $this->pageRepository->findLastPosts();
        return $res;
    }

    public function getLastPostsOfPageIsOnlineOrderByLastModifDescAndOrderByPargs($limit)
    {
        $res = $this->pageRepository->findLastPostsOfPageIsonlineOrderByLastModifDescAndOrderByPargs($limit);
        return $res;
    }

    /**
     * cas object
     * Undocumented function
     * Return array menus with key = level and sort array
     */
    /*    private function groupedMenusByLevelAndOrder(array $menus)
    {

        if (empty($menus)) {
            return;
        }
        $groupedMenus = [];
        foreach ($menus as $m) {
            $level = $m->getLevel();
            if (!isset($groupedMenus[$level])) {
                $groupedMenus[$level] = [];
            }
            $groupedMenus[$level][] = (array)$m;
            usort($groupedMenus[$level], function ($a, $b) {
                if ($a->getOrdre() == $b->getOrdre())
                    return (0);
                return (($a->getOrdre() < $b->getOrdre()) ? -1 : 1);
            });
        }
        return $groupedMenus;
    }
 */

    /**
     * cas array
     * Return array menus with key = level and sort array
     * add router edit menu
     */
    private function groupedMenusByLevelAndOrder(array $menus)
    {

        if (empty($menus)) {
            return;
        }
        $groupedMenus = [];
        foreach ($menus as $m) {
            $level = $m['level'];
            if (!isset($groupedMenus[$level])) {
                $groupedMenus[$level] = [];
            }

            $m['routerEditMenu'] = self::generateRouteEdit($m['id']);
            $groupedMenus[$level][] = $m;
            usort($groupedMenus[$level], function ($a, $b) {
                if ($a['ordre'] == $b['ordre'])
                    return (0);
                return (($a['ordre'] < $b['ordre']) ? -1 : 1);
            });
        }
        return $groupedMenus;
    }


    // public function generateRouteEdit($entityId)
    // {
    //     return $this->adminUrlGenerator
    //         ->setController(PageCrudController::class)
    //         ->setAction('edit')
    //         ->setEntityId($entityId)
    //         ->generateUrl();
    // }

    public function generateRouteEdit($entityId)
    {
        return $this->adminUrlGenerator
            ->setController(PageCrudController::class)
            ->setAction('edit')
            ->setEntityId($entityId)
            ->set('from', 'mainMenu')
            ->generateUrl();
    }

    public function getMenuItemsByLevelAndStatus($level, $online)
    {
        return $this->pageRepository->findMenuByLevelAndStatus($level, $online);
    }

    public function getMenuItemsByLevelAndStatusAndParentId($level, $online, $parentId)
    {
        return $this->pageRepository->findMenuByLevelAndStatusAndParentId($level, $online, $parentId);
    }

    public function getMenusByUrl($url)
    {
        return $this->pageRepository->findMenusByUrl($url);
    }

    /**
     * *Get Structur Menu from levele 1 to level + 1
     */
    public function structuredMenus($parentId, $limitLevel, $levelParent = 1, ?string $from = null)
    {
        $children = [];
        $parent = [];
        $parentChildren = [];
        //get structured menus
        $result = $this->pageRepository->fetchMenuToMaxAnyLevel($parentId, $limitLevel, $from, $levelParent);

        if ($result) {
            //get slug each page menu
            $resultWithSlug = $this->getSlugMenuFromChildToFirstParentAndCombinesByslach($result, $from);
            //groupe level parent => children
            $children = $this->buildNestedStructureWithParentId($resultWithSlug, $parentId);
            $parent = $resultWithSlug[0]; //parent
        }
        $parentChildren['parent'] = $parent;
        $parentChildren['parent']['children'] = $children;
        $parentChildren['parent']['countChildren'] = count($children);

        return $parentChildren;
    }

    public function getSlugMenuFromChildToFirstParentAndCombinesByslach($result, ?string $from)
    {
        foreach ($result as $key => $res) {
            $slugArray = $this->structuredBreadcrumb($res['parent_id'] ?? $res['parentId'], $res['url'], $from);
            if (!empty($slugArray)) {
                $result[$key]['slug'] = implode('/', $slugArray);
            }
        }
        return $result;
    }

    /**
     * get slug page from perId and url
     */
    public function getSlugPage($parentId, $url)
    {
        $slug = null;

        if (is_null($parentId)) {
            $slug = implode('/', [$url]);
        } else {
            $slugArray = $this->structuredBreadcrumbForBO($parentId, $url);
            if (!empty($slugArray)) {
                $slug = implode('/', $slugArray);
            }
        }

        return $slug;
    }

    public function structuredBreadcrumb($parentId, $url, ?string $from)
    {
        $Breadcrumb = [];
        //get structured menus from children to parent
        $result = $this->pageRepository->fetchStructureFromChildToParent($parentId, $url, $from);
        if ($result) {
            $Breadcrumb = self::getLibellebreadcrumbfromChildToFirstParent($result);
        }
        return $Breadcrumb;
    }

    public function structuredBreadcrumbForBO($parentId, $url)
    {
        $Breadcrumb = [];
        //get structured menus from children to parent
        $result = $this->pageRepository->fetchStructureFromChildToParentForBo($parentId, $url);
        if ($result) {
            $Breadcrumb = self::getLibellebreadcrumbfromChildToFirstParent($result);
        }
        return $Breadcrumb;
    }

    public function structuredBreadcrumbWithParentId($parentId, $url, ?string $from)
    {
        $Breadcrumb = [];
        //get structured menus from children to parent
        //$menu = $this->pageRepository->fetchStructureFromChildToParent($parentId, $url); //todo remove this
        $menu = $this->pageRepository->fetchStructureFromChildToParentOfBreadcrumb($parentId, $url, $from);
        if ($menu) {
            $menuRes = $this->checkPageHasContentOrNo($menu);
            $Breadcrumb = self::getLibellebreadcrumbfromChildToFirstParentWithParentId($menuRes, $from);
        }
        return $Breadcrumb;
    }

    private function checkPageHasContentOrNo($menu)
    {
        if (!empty($menu)) {
            foreach ($menu as $indexMenu => $m) {
                if ($m['paragraph_count'] == 0) {
                    //verif if existe banner or no
                    if ($m['title_banner']) {
                        $menu[$indexMenu]['isLinked'] = true;
                        //href
                    } else {
                        $menu[$indexMenu]['isLinked'] = false;
                    }
                } else {
                    $menu[$indexMenu]['isLinked'] = true;
                }
            }
        }
        return $menu;
    }

    private function getLibellebreadcrumbfromChildToFirstParent($menus)
    {
        $res = [];
        foreach ($menus as $menu) {
            $res[] = $menu['url'];
        }
        return $res;
    }

    private function getLibellebreadcrumbfromChildToFirstParentWithParentId($menus, ?string $from)
    {
        $res = [];
        foreach ($menus as $menu) {
            $slugArray = $this->structuredBreadcrumb($menu['parent_id'], $menu['url'], $from);
            if (!empty($slugArray)) {
                $slug = implode('/', $slugArray);
                $res[] = ['id' => $menu['id'], 'level' => $menu['level'], 'url' => $menu['url'], 'libelle' => $menu['libelle'], 'slug' => $slug, 'isLinked' => $menu['isLinked']];
            }
        }
        return $res;
    }

    public function  buildNestedStructureWithParentId($array, $parentId = 0)
    {

        $result = [];
        foreach ($array as $item) {
            if ($item["parent_id"] == $parentId) {
                $item["countChildren"] = count($this->buildNestedStructureWithParentId($array, $item["id"]));
                $item["children"] = $this->buildNestedStructureWithParentId($array, $item["id"]);
                if (count($this->buildNestedStructureWithParentId($array, $item["id"])) == 0) {
                    $item["childrenUrls"] = [];
                }
                $result[] = $item;
            }
        }
        return $result;
    }

    public function getChoicesLocation($parentId, $limitLevel)
    {
        $choices = [];
        $parentsChildren =  self::structuredMenus($parentId, $limitLevel, 1, null);
        if (!empty($parentsChildren) && !empty($parentsChildren['parent'])  && !empty($parentsChildren['parent']['children'])) {
            foreach ($parentsChildren['parent']['children'] as $indexLevel2 => $childLevel2) {
                if (array_key_exists('children', $childLevel2) && !empty($childLevel2['children'])) {
                    foreach ($childLevel2['children'] as $indexLevel3 => $childLevel3) {
                        $choices[$childLevel2['libelle'] . ' - ' . $childLevel3['libelle']] = $childLevel2['libelle'] . '-' . $childLevel3['libelle'];
                    }
                }
            }
        }
        return $choices;
    }

    private function groupArrayByValueKeyParentId(array $inputArray, $groupByKey, $groupByValue)
    {
        $groupedArray = [];

        foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {
                $groupedArray[] = $item;
            }
        }
        return $groupedArray;
    }

    private function groupArrayByValueKeyLevel(array $inputArray, $groupByKey, $groupByValue, $parents)
    {
        $parents['level1'] = [];
        $parents['level2'] = [];
        $parents['level3'] = [];
        $parents['level4'] = [];
        $parents['level4'] = [];
        $parents['level6'] = [];
        foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {
                $parents['level' . $groupByValue][] = $item;
            }
        }


        /*    foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {
                $parents['children'][] = $item;
            } else {
                $parents['parent'] = $item;
            }
        } */
        return $parents;
    }

    /*   private function groupArrayByValueKeyLevel(array $inputArray, $groupByKey, $groupByValue, $parents)
    {
        foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {

                if ($groupByValue == 1) {
                    $parents['parent'] = $item;
                } else if ($groupByValue == 3) {
                    $parents['parent'] = [];
                    $parents['children'][] = $item;
                }
                /*     else if ($groupByValue == 3) {
                    $parents[0]['childrenLevelTwo'][0]['childrenLevelThree'][] = $item;
                } else if ($groupByValue == 4) {
                    $parents[0]['childrenLevelTwo'][0]['childrenLevelThree'][0]['childrenLevelFour'][] = $item;
                } else if ($groupByValue == 5) {
                    $parents[0]['childrenLevelTwo'][0]['childrenLevelThree'][0]['childrenLevelFour'][0]['childrenLevelFive'][] = $item;
                } else if ($groupByValue == 6) {
                    $parents[0]['childrenLevelTwo'][0]['childrenLevelThree'][0]['childrenLevelFour'][0]['childrenLevelFive'][0]['childrenLevelSix'][] = $item;
                }
            }
        }

        return $parents;
    }*/

    private function groupArrayByValueKeyLevel2(array $inputArray, $groupByKey, $groupByValue, $parents)
    {
        foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {
                $parents[0]['children'][$item['id']] = $item;
            }
        }
        return $parents;
    }

    private  function groupArrayByValueKeyLevel3(array $inputArray, $groupByKey, $groupByValue, $parents)
    {
        foreach ($inputArray as $item) {
            if (isset($item[$groupByKey]) && $item[$groupByKey] === $groupByValue) {
                $parents[0]['children'][$item['parent_id']]['children'][] = $item;
            }
        }
        return $parents;
    }

    public function getInfoLastPostAndAddSlug($posts)
    {
        $dataPosts = [];
        foreach ($posts as $key => $post) {
            //get info parent where by parentId
            $parent = $this->pageRepository->findById($post['parentId']);
            $cleaned_text = self::cleanTextEditor($post['paragraphes']);
            $dataPosts[] = [
                'idPage' => $post['id'],
                'url' => $post['url'],
                'slug' => '/' . $post['slug'],
                'parentId' => $post['parentId'],
                'parentLibelle' => $parent ? $parent->getLibelle() : null,
                'libelle' => $post['libelle'],
                'text' => $cleaned_text
            ];
        }
        return $dataPosts;
    }

    private function getFirstContentParags($contents)
    {
        $text = null;
        if (!empty($contents)) {
            foreach ($contents as $key => $content) {
                if (!$content['text']) {
                    continue;
                }
                if ($content['text']) {
                    $textValue = $this->filterContentParag->removeImgTags($content["text"]);
                    $text = substr($textValue, 0, 100);
                    break;
                }
            }
        }
        return $text;
    }

    public function cleanTextEditor($contents)
    {
        $textValue = null;
        if (!empty($contents)) {
            foreach ($contents as $key => $content) {
                if (!$content['text']) {
                    continue;
                }
                if ($content['text']) {
                    $textValue = $this->cleanAndTrimText($content["text"], 150);
                    break;
                }
            }
        }
        return $textValue;
    }
    public function cleanAndTrimText($text, $maxLength = 150)
    {
        // Remove HTML entities and decode them
        $cleanedText = html_entity_decode($text);

        // Remove special characters and tags
        $cleanedText = strip_tags($cleanedText);

        // Remove special characters using regex
        /*      $cleanedText = preg_replace(
            "/[^\p{L}\p{N}\s']/u",
            '',
            $cleanedText
        ); */
        // dump($cleanedText);


        // Trim the text if it exceeds the maximum length
        if (mb_strlen($cleanedText) > $maxLength) {
            $trimmedText = mb_substr($cleanedText, 0, $maxLength);
            return $trimmedText;
        }

        return $cleanedText;
    }


    /*    public  function cleanAndTrimText($text, $maxLength = 150)
    {
        $cleanedText = preg_replace('/<[^>]*>/', '', $text);

        if (mb_strlen($cleanedText) > $maxLength) {
            $trimmedText = mb_substr($cleanedText, 0, $maxLength);

            return $trimmedText;
        }



        return $cleanedText;
    } */

    public function RemovePage(Page $menus)
    {
        $currentUser = $this->currentUserHelper->getCurrentUser();
        //add save History
        $this->historySubscribe->saveHistory($currentUser, 'Suppression page id ' . $menus->getId(), 'Page');
        //change file siteMap
        $m = $menus;
        $this->em->remove($menus);
        $this->em->flush();
        self::regenerateSiteMapForPages($m);
    }

    public function RemovePageWithId($id)
    {
        $menu = $this->pageRepository->find($id);
        self::RemovePage((object)$menu);
        return true;
    }

    public function checkIfExistPageWithUrlAndGetInfos(string $url)
    {
        return $this->pageRepository->findOneMenuByCritereAndGetInfosAndOrderByAscContent('url', $url);
    }

    //getContent page
    public function getOneMenuByCritere($critere, $value)
    {
        return $this->pageRepository->findOneMenuByCritere($critere, $value);
    }

    public function getChildrenIsOnlineWithParentId($id, $from)
    {
        if ($from) {
            return  $this->pageRepository->findChildrenIsNotOnlineWithParentId($id);
        } else {
            return  $this->pageRepository->findChildrenIsOnlineWithParentId($id);
        }
    }

    public function getMenuById($id)
    {
        return  $this->pageRepository->find($id);
    }

    public function getPageIsOnlineAndHasContenuAndWherePerIdNotNullAndOrderByNomberOccurenceOrLastModif($query)
    {
        return $this->paragraphesPageRepository->findPageIsOnlineAndHasContenuAndWherePerIdNotNullAndOrderByNomberOccurenceOrLastModif($query);
    }

    public function getMenusForSiteMap()
    {
        $menus =
            $this->groupedMenusByLevelAndOrder($this->pageRepository->getAllMenusWithoutPageNSAndActive());;
        $planingMenu =  [
            'childLevelOne' => $menus['1'] ?? [],
            'childLevelTwo' => $menus['2']  ?? [],
            'childLevelThree' => $menus['3']  ?? [],
            'childLevelFour' => $menus['4']  ?? [],
            'childLevelFive' => $menus['5']  ?? [],
            'childLevelSix' => $menus['6']  ?? [],
        ];
        foreach ($planingMenu as $keyPlaningMenu => $menu) {
            foreach ($menu as $key => $m) {
                $slug = $this->getSlugPage($m['parentId'], $m['url']);
                $planingMenu[$keyPlaningMenu][$key]['slug'] = $slug;
            }
        }
        return $planingMenu;
    }

    public function regenerateSiteMapForPages($entity)
    {
        if ($entity instanceof Page) {
            $xmlFile = 'sitemap.articles.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
        }
    }

    private function updateLastModForFileXml()
    {
        $filePath = 'sitemap.xml'; // Replace this with the path to your XML file
        $xml = simplexml_load_file($filePath);
        if ($xml) {
            // Get the current date and time in the desired format
            $currentDateTime = date("Y-m-d\TH:i:sP"); // Example format: 2023-12-19T12:30:00+01:00

            // Update the desired <lastmod> tag
            foreach ($xml->sitemap as $sitemap) {
                if ((string)$sitemap->loc === $_ENV['SITE_URL'] . '/sitemap.articles.xml') {
                    $sitemap->lastmod = $currentDateTime;
                }
            }

            // Save the updated XML back to the file
            $xml->asXML($filePath);
            // echo 'lastmod updated successfully.';
        } else {
            echo 'Failed to load XML file.';
        }
    }

    public function ClearFileXml($filePath)
    {
        // Charger le contenu XML existant
        $dom = new DOMDocument();
        $dom->load($filePath);

        // Supprimer tous les éléments <url>
        $urls = $dom->getElementsByTagName('url');
        while ($urls->length > 0) {
            $url = $urls->item(0);
            $url->parentNode->removeChild($url);
        }
        // Enregistrer les modifications dans le fichier XML
        $dom->save($filePath);
    }

    public function GenerateSiteMapModel($filePath, $entity)
    {
        // Charger le contenu XML existant
        $xmlContent = file_get_contents($filePath);
        // Créer un objet SimpleXMLElement à partir du contenu XML
        $xml = new SimpleXMLElement($xmlContent);
        // Créer un nouvel élément <url>
        if ($entity instanceof Page) {
            $pages = $this->getMenusForSiteMap();
            foreach ($pages as $pagesResult) {
                foreach ($pagesResult as $page) {
                    $newUrl = $xml->addChild('url');
                    $newUrl->addChild('loc',  $_ENV['SITE_URL'] . '/' . $page['slug'] . '.html/');
                    $newUrl->addChild('lastmod', self::getDateLastMod($page));
                    $newUrl->addChild('changefreq', 'weekly');
                    $newUrl->addChild('priority', '0.8');
                }
            }
        }

        // Enregistrer les modifications dans le fichier XML
        $xml->asXML($filePath);
    }

    public function getPagesPrincipales()
    {
        return $this->pageRepository->findAllPrincipalePages();
    }

    private function getDateLastMod($data)
    {
        $lastmod = date("Y-m-d\TH:i:sP");

        if (array_key_exists('updatedAT', $data)) {
            if ($data['updatedAT']) {
                if ($data['updatedAT'] instanceof DateTime) {
                    $lastmod = $data['updatedAT']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                } elseif ($data['updatedAT']) {
                    $lastmod = date('Y-m-d\TH:i:s', strtotime($data['updatedAT'])); // Convert to a timestamp
                }
                return $lastmod;
            }
        } else {
            if ($data['updatedAt']) {
                if ($data['updatedAt'] instanceof DateTime) {
                    $lastmod = $data['updatedAt']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                } elseif ($data['updatedAt']) {
                    $lastmod = date('Y-m-d\TH:i:s', strtotime($data['updatedAt'])); // Convert to a timestamp
                }
                return $lastmod;
            }
        }
        if ($data['createdAt']) {
            if ($data['createdAt'] instanceof DateTime) {
                $lastmod = $data['createdAt']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
            } elseif ($data['createdAt']) {
                $lastmod = date('Y-m-d\TH:i:s', strtotime($data['createdAt'])); // Convert to a timestamp
            }
            return $lastmod;
        }



        return $lastmod;
    }
}
