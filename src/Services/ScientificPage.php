<?php



namespace App\Services;

use App\Services\HomeService;
use App\Services\GlobalService;
use App\Repository\PageRepository;
use Symfony\Bundle\SecurityBundle\Security;



class ScientificPage
{

    public function __construct(

        private PageRepository $pageRepository,

        private HomeService $homeService,

        private GlobalService $globalService,

        private Security $security,

    ) {
    }



    public function getScientificPageElements(string $pageUrl)
    {
        $pageUrl = str_replace("/voies-aeriennes/", "/appareil-respiratoire-orl/", $pageUrl);
        $pageUrl = str_replace("/autres-cancers/", "/autres-types-de-cancers/", $pageUrl);
        $userAuthenticated = $this->security->getUser();
        // $isGranted = $this->security->isGranted('IS_AUTHENTICATED_FULLY');
        $metaTitle = null;
        $metaDescription = null;
        $ogImage = null;
        $canonicalUrl = null;
        $breadcrumb = null;
        $paragraphes = null;
        $hasContent = false;
        $children = null;
        $sidebar = null;
        $pageUrl = str_replace('.html', '', $pageUrl);
        $segments = explode('/', $pageUrl);

        // Filtrer les éléments indésirables
        $filteredSegments = array_filter($segments, function ($segment) {
            // Retirer les éléments de longueur 1 comme /r/
            return strlen($segment) > 1;
        });

        // $filteredSegments = array_unique($filteredSegments);
        $filteredSegments = array_values($filteredSegments);
        $previousId = 0;
        $allPagesData = [];
        $iterator = 1;
        $pageData = null;

        foreach ($filteredSegments as $key => $slug) {
            if ($key == 0) {
                if ($userAuthenticated) {
                    $loopData = $this->pageRepository->findOneBy(['url' => $slug]);
                } else {
                    $loopData = $this->pageRepository->findOneBy(['url' => $slug, 'online' => 1]);
                }
            } else {
                // On a constaté que plusieurs pages partagent le même slug.
                if ($userAuthenticated) {
                    $loopData = $this->pageRepository->findOneBy(['url' => $slug, 'parentId' => $previousId,]);
                    if (!$loopData) {
                        $loopData = $this->pageRepository->findOneBy(['url' => $slug]);
                    }
                } else {
                    $loopData = $this->pageRepository->findOneBy([
                        'url' => $slug,
                        'online' => 1,
                        'parentId' => $previousId,
                    ]);

                    if (!$loopData) {
                        $loopData = $this->pageRepository->findOneBy([
                            'url' => $slug,
                            'online' => 1,
                        ]);
                    }
                }
            }


            if (!$loopData) {
                return false;
            }

            $parentId = $loopData->getParentId();
            if ($key == 0) {
                $previousId = $parentId;
            }

            if ($parentId == $previousId) {
                $pageData = $loopData;

                if (count($pageData->getParagraphes()) > 0) {
                    $hasContent = true;
                } else {
                    $hasContent = false;
                }

                $parentSlug = $canonicalUrl;
                $canonicalUrl .= '/' . $slug;

                $breadcrumb[] = [
                    'id' => $pageData->getId(),
                    'label' => $pageData->getLibelle(),
                    'level' => $pageData->getLevel(),
                    'hasContent' => $hasContent,
                    'url' => $canonicalUrl,
                ];

                $previousId = $pageData->getId();

                $allPagesData[$iterator] = [
                    'id' => $pageData->getId(),
                    'canonicalUrl' => $canonicalUrl,
                ];
                $iterator++;
            }
        }

        if ($pageData) {
            if ($pageData->getMetas()) {
                $metaTitle = $pageData->getMetas()->getTitle();
                if ($metaTitle == null || $metaTitle == '...') {
                    $metaTitle = $pageData->getLibelle();
                }
                $metaTitle = strip_tags($metaTitle);
                $metaDescription = $pageData->getMetas()->getDescr();
                if ($metaDescription) {
                    $metaDescription = strip_tags($metaDescription);
                }
                $ogImage = $pageData->getMetas()->getUrlImg();
            }

            $paragraphes = $pageData->getParagraphes();
            $childrenQuery = $this->pageRepository->findBy(
                ['parentId' => $pageData->getId(), 'online' => 1],
                ['ordre' => 'ASC']
            );
            $children = $this->globalService->getDecoratedChildren($childrenQuery, $canonicalUrl);
            $level = $pageData->getLevel();
            if ($hasContent) {
                if ($level == 1) {
                    $sidebar = $children;
                } elseif ($level < 4) {
                    $parentId = $allPagesData[$level - 1]['id'];
                    $parentSlug = $allPagesData[$level - 1]['canonicalUrl'];
                } else {
                    $parentId = $allPagesData[$level - 2]['id'];
                    $parentSlug = $allPagesData[$level - 2]['canonicalUrl'];
                }
                $sidebarQuery = $this->pageRepository->findBy(
                    ['parentId' => $parentId, 'online' => 1],
                    ['ordre' => 'ASC']

                );
                $sidebar = $this->globalService->getDecoratedChildren($sidebarQuery, $parentSlug);
            } else {
                $sidebar = $children;
            }
        }

        return [
            'id' => $pageData ? $pageData->getId() : null,
            'canonicalUrl' => $canonicalUrl,
            'title' => $pageData ? $pageData->getLibelle() : null,
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
            'ogImage' => $ogImage,
            'breadcrumb' => $breadcrumb,
            'paragraphes' => $paragraphes,
            'showBlocFaq' => $pageData ? $pageData->isShowBlocFaq() : null,
            'titleBlocFaq' => $pageData ? $pageData->getTitleBlocFaq() : null,  
            'elementsFaq'=> $pageData ? $pageData->getElementsBlocFaqs() : null,
            'children' => $children,
            'sidebar' => $sidebar,
            'cover' => $pageData ? $pageData->getCoverImage() : null,
            'coverPosition' => $pageData ? $pageData->getPositionImage() : null,
            'titleBanner' => $pageData ? $pageData->getTitleBanner() : null,
            'descriptionBanner' => $pageData ? $pageData->getDescriptionBanner() : null,
            'positionText' => $pageData ? $pageData->getPositionText() : null,
            'firstSlug' => $pageData ? $pageData->getFirstSlug() : null,
            'secondSlug' => $pageData ? $pageData->getSecondSlug() : null,
            'createdAt' => $pageData ? $pageData->getCreatedAt() : null,
            'updateAt' => $pageData ? $pageData->getUpdatedAT() : null,
            'publishDate' => $pageData ? ($pageData->getUpdatedAT() ?: $pageData->getCreatedAt()) : null,
            'showSummary' => $pageData ? $pageData->isShowSummary() : null,
            'summary' => $pageData ? $pageData->getSummary() : null,
            'citation' => $pageData ? $pageData->getCitation() : null,
        ];
    }

    private function getLastParg($paragraphes)
    {
        $publishDate = null;
        $pargs = $paragraphes ? $paragraphes->toArray() : [];

        if (empty($pargs)) {
            return $publishDate;
        }

        $lastParg = end($pargs);
        $titre = strtolower($lastParg->getTitle());

        if ($titre === 'mise à jour' || $titre === 'mise à jour ou relu') {
            $publishDate = $lastParg->getText();
        }

        return $publishDate;
    }
}
