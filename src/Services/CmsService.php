<?php

namespace App\Services;

use App\Repository\CmsRepository;
use App\Repository\PageRepository;

class CmsService
{

    const CRITERS = [
        "plan-du-site",
        "contact",
        "glossaire",
        "mentions-legales",
    ];

    public function __construct(private CmsRepository $cmsRepository, private PageRepository $pageRepository)
    {
    }


    public function getCmsIsOnlineAndByLibelleAndByOrderContent()
    {
        return $this->cmsRepository->findCmsIsOnlineAndByLibelleAndByOrderContent(true);
    }

    //TODO: maybe use the code is commented
    public function groupedPageCmsArrayContactAndOtherArrayNextPages($PagesCms)
    {
        $pagesResult = [];
        if (!empty($PagesCms)) {
            foreach ($PagesCms as $key => $value) {
                $pagesResult[$value->getUrl()] = [
                    'id' => $value->getId(),
                    'libelle' => $value->getLibelle(),
                    'url' => $value->getUrl(),
                    'updatedAt' => $value->getUpdatedAt(),
                    'createdAt' => $value->getCreatedAt(),
                    /*              'online' => $value->isOnline(),
                    'metaTitle' => $value->getMetaTitle(),
                    'metaDescription' => $value->getMetaDescription(),
                    'pathImage' => $value->getPathImage(), */
                ];
                /*               $pagesResult[$value->getUrl()]['contents'] = [];
                if ($value->getContents()) {
                    foreach ($value->getContents() as $content) {
                        if ($content) {
                            $pagesResult[$value->getUrl()]['contents'][] = [
                                'id' => $content->getId(),
                                'ordre' => $content->getOrdre(),
                                'title' => $content->getTitle(),
                                'text' => $content->getText(),
                            ];
                        }
                    }
                } */
            }
        }
        return $pagesResult;
    }

    public function getCmsPageWithUrlAndContents($url)
    {
        return $this->cmsRepository->findCmsByCritereAndGetContents('url', $url);
    }

    public function getSeoPageCms($critere, $url)
    {
        return $this->cmsRepository->getSeoPageCms($critere, $url);
    }
}
