<?php

namespace App\Controller\Backend\API;

use App\Controller\Backend\PageCrudController;
use App\Entity\Page;
use App\Repository\HomeRepository;
use App\Repository\PageRepository;
use App\Services\MenuService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Contracts\Translation\TranslatorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use SebastianBergmann\Environment\Console;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class MenuController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private AdminUrlGenerator $adminUrlGenerator,
        private MenuService $menuService,
        private TranslatorInterface $translatorInterface,
        private HomeRepository $homeRepository,
        private PageRepository $pageRepository
    ) {
    }

    #[Route('/admin_5AIC/api/setOrdre', name: 'set_ordre_menu', options: ['expose' => true])]

    public function setOrderMenu(Request $request): JsonResponse
    {
        try {
            $message = $this->translatorInterface->trans('aucune_data');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                $this->menuService->setOrderMenu($data);
                $message = $this->translatorInterface->trans('msg_success_order_effectuer');
                $status = true;
            }
            return $this->json(array('success' => $status, 'message' => $message));
        } catch (\Exception $e) {
            return $this->json(array('success' => false, 'message' => $e->getMessage()));
        }
    }

    #[Route('/admin_5AIC/api/duplicate', name: 'duplicate_menu', options: ['expose' => true])]

    public function duplicateMenu(Request $request): JsonResponse
    {
        try {

            $message = $this->translatorInterface->trans('data_not_found');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                $menu = $this->menuService->duplicateMenu($data);
                $message = $this->translatorInterface->trans('msg_success_duplicate_effectuer');
                $status = true;
                $routerEditMenu = $this->menuService->generateRouteEdit($menu->getId());
                $slugDetail = $this->menuService->getSlugPage($menu->getParentId(), $menu->getUrl());

                $contentBoxPage = self::returnHtmlContentMenu($menu, $data['level'], $routerEditMenu, $slugDetail);
            }
            return $this->json(array('success' => $status, 'message' => $message, 'contentBoxPage' => $contentBoxPage));
        } catch (\Exception $e) {
            return $this->json(array('success' => false, 'message' => $e->getMessage(), 'contentBoxPage' => null));
        }
    }

    #[Route('/admin_5AIC/api/save/new', name: 'save_new_page', options: ['expose' => true])]

    public function saveNewPageOrMenu(Request $request)
    {
        try {

            $message = $this->translatorInterface->trans('data_not_found');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                //verifier si exist Url Or Non
                $existed = self::checkUrlPageIsExist($data);
                if ($existed) {
                    return $this->json(array('success' => false, 'message' => 'Il y a une page existe déja', 'contentBoxPage' => null));
                    exit;
                }
                $menu = $this->menuService->addPageOrMenu($data);
                $message = $this->translatorInterface->trans('msg_success_save_new_page');
                $status = true;
                $routerEditMenu = $this->menuService->generateRouteEdit($menu->getId());
                $slugDetail = $this->menuService->getSlugPage($menu->getParentId(), $menu->getUrl());
                $contentBoxPage = self::returnHtmlContentMenu($menu, $data['levelValue'], $routerEditMenu, $slugDetail);
                //save firstSlug
                $menu->setFirstSlug($slugDetail . '.html/');
                $this->em->persist($menu);
                $this->em->flush();
            }
            return $this->json(array('success' => $status, 'message' => $message, 'contentBoxPage' => $contentBoxPage));
        } catch (\Exception $e) {
            return $this->json(array('success' => false, 'message' => $e->getMessage(), 'contentBoxPage' => null));
        }
    }

    #[Route('/admin_5AIC/api/changeStatus', name: 'change_status_page', options: ['expose' => true])]

    public function ChangeStatusOffline(Request $request)
    {
        try {
            $message = $this->translatorInterface->trans('data_not_found');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                $statusPage = $this->menuService->changeStatusPage($data);
                $message = $this->translatorInterface->trans('msg_success_change_status_effectuer');
                $status = true;
            }
            return $this->json(array('success' => $status, 'message' => $message, "statusPage" => $statusPage));
        } catch (\Exception $e) {
            return $this->json(array('success' => false, 'message' => $e->getMessage()));
        }
    }

    #[Route('/admin_5AIC/api/removePage', name: 'remove_page', options: ['expose' => true])]

    public function RemovePage(Request $request)
    {
        try {
            $message = $this->translatorInterface->trans('data_not_found');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                $message = $this->translatorInterface->trans('msg_success_delete_page_effectuer');
                $status = true;
                //verif if has children or non
                $menusParentAndChildren = $this->menuService->structuredMenus($data['perId'], ($data['level'] + 5), $data['level'], null);
                if (empty($menusParentAndChildren['parent']['children'])) {
                    $this->menuService->RemovePageWithId($data['perId']);
                    return $this->json(array('success' => $status, 'message' => $message, 'idChildrens' => []));
                } else {
                    $parentAndIdsChildren = $this->menuService->getChildrenToUpdateAparentToRemove($menusParentAndChildren, $data['level'], ($data['level'] + 1));

                    //Remove Page
                    $this->menuService->RemovePage($parentAndIdsChildren['parent']);
                    if (!empty($parentAndIdsChildren['idChildrens'])) {
                        $update = $this->menuService->updateChildrenWhenRemoveParent($parentAndIdsChildren['idChildrens']);
                        if (!$update) {
                            $message = $this->translatorInterface->trans('error_cannot_delete_page');
                            $status = false;
                        }
                    }
                    return $this->json(array(
                        'success' => $status,
                        'message' => $message,
                        'idChildrens' => $parentAndIdsChildren['idChildrens'] ?? array()
                    ));
                }
            }
        } catch (\Exception $e) {
            return $this->json(array('error' => false, 'message' => $e->getMessage(), 'function' => $e->getTraceAsString()));
        }
    }

    #[Route('/admin_5AIC/api/removePage/fromEditForm', name: 'remove_page_from_edit_form', options: ['expose' => true])]

    public function RemovePageFromEditForm(Request $request)
    {
        try {
            $message = $this->translatorInterface->trans('data_not_found');
            $status = false;
            $data = json_decode($request->getContent(), true);

            if ($data) {
                $message = $this->translatorInterface->trans('msg_success_delete_page_effectuer');
                $status = true;
                if ($data['level'] == "") {
                    $this->menuService->RemovePageWithId($data['perId']);
                    return $this->json(array('success' => $status, 'message' => $message, 'idChildrens' => []));
                }
                $menusParentAndChildren = $this->menuService->structuredMenus($data['perId'], ($data['level'] + 5), $data['level'], null);
                if (empty($menusParentAndChildren['parent']['children'])) {
                    $this->menuService->RemovePageWithId($data['perId']);
                    return $this->json(array('success' => $status, 'message' => $message, 'idChildrens' => []));
                } else {
                    $parentAndIdsChildren = $this->menuService->getChildrenToUpdateAparentToRemove($menusParentAndChildren, $data['level']);
                    //Remove Page
                    $this->menuService->RemovePage($parentAndIdsChildren['parent']);
                    if (!empty($parentAndIdsChildren['idChildrens'])) {
                        $update = $this->menuService->updateChildrenWhenRemoveParent($parentAndIdsChildren['idChildrens']);
                    }
                    return $this->json(array('success' => $status, 'message' => $message, 'idChildrens' => $parentAndIdsChildren['idChildrens'] ?? array()));
                }
            }
        } catch (\Exception $e) {
            return $this->json(array('error' => false, 'message' => $e->getMessage(), 'function' => $e->getTraceAsString()));
        }
    }

    #[Route('/admin_5AIC/api/check/page/exist', name: 'url_check_url_page_exist', options: ['expose' => true])]
    public function checkUrlPageExist(Request $request)
    {
        try {
            $message = $this->translatorInterface->trans('url_existe');
            $status = false;
            $data = json_decode($request->getContent(), true);
            if ($data) {
                if ($data['idParent'] == "0") {
                    $page = $this->pageRepository->findBy([
                        'parentId' => $data['idParent'],
                        'url' => $data['slug'],
                    ]);
                    if (!empty($page)) {
                        return $this->json(array('success' => $status, 'message' => $message));
                    } else {
                        return $this->json(array('success' => true, 'message' => 'new Url'));
                    }
                } else {
                    $page = $this->pageRepository->find($data['idParent']);
                    if (!$page) {
                        return $this->json(array('error' => false, 'message' => 'Page Not found'));
                    }
                    $newUrl = ($page->getSecondSlug() ?? $page->getFirstSlug()) . "/" . $data['slug'];
                    
                    // $newUrl = 'web/artcile-a'; //todo remove just for test
                    //find newUrl exist o non 
                    $entity_id = $data['entityId'] ?? null;
                    $existUrl = $this->pageRepository->findByFirstSlugOrSecondSlug($newUrl, $entity_id);
                    if ($existUrl) {
                        return $this->json(array('success' => $status, 'message' => $message));
                    } else {
                        return $this->json(array('success' => true, 'message' => 'new Url'));
                    }
                }
            }
        } catch (\Exception $e) {
            return $this->json(array('error' => false, 'message' => $e->getMessage(), 'function' => $e->getTraceAsString()));
        }
    }

    private function returnHtmlContentMenu(Page $menu, $level, $routerEditMenu, $slugDetail)
    {
        return $this->render('bundles/EasyAdminBundle/crud/menu/include/level-any.html.twig', [
            'menu' => $menu,
            'level' => $level,
            'routerEditMenu' => $routerEditMenu,
            'routeDetail' => $slugDetail,
        ])->getContent();
    }

    private function checkUrlPageIsExist($data)
    {
        $existePage = false;
        if ($data['perIdValue'] == "0") {
            $page = $this->pageRepository->findBy([
                'parentId' => $data['perIdValue'],
                'url' => $data['urlInput'],
            ]);
            if ($page) {
                $existePage = true;
            }
        } else {
            $page = $this->pageRepository->find($data['perIdValue']);
            if (!$page) {
                return false;
                exit;
            }
            $newUrl = ($page->getSecondSlug() ?? $page->getFirstSlug()) . $data['urlInput'];
            // $newUrl = 'web/artcile-a'; //todo remove just for test
            //find newUrl exist o non 
            $existUrl = $this->pageRepository->findByFirstSlugOrSecondSlug($newUrl);
            if ($existUrl) {
                $existePage = true;
            } else {
                $existePage = false;
            }
        }
        return $existePage;
    }
}
