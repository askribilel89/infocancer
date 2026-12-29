<?php

namespace App\Controller\IndexNow;

use App\Entity\Glossary;
use App\Repository\FAQRepository;
use App\Repository\GlossaryRepository;
use App\Services\IndexNowService;
use App\Services\MenuService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Services\GlobalService;

class IndexNowController extends AbstractController
{
    private IndexNowService $indexNowService;
    private MenuService $menuService;
    private GlobalService $globalService;
    private FAQRepository $faqRepository;
    private GlossaryRepository $glossaryRepository;

    public function __construct(
        IndexNowService $indexNowService,
        MenuService $menuService,
        GlobalService $globalService,
        FAQRepository $faqRepository,
        GlossaryRepository $glossaryRepository
    ) {
        $this->indexNowService = $indexNowService;
        $this->menuService = $menuService;
        $this->globalService = $globalService;
        $this->faqRepository = $faqRepository;
        $this->glossaryRepository = $glossaryRepository;
    }

    #[Route('/index-now/submit', name: 'index_now_submit')]
    public function submit(): JsonResponse
    {
        $host = 'www.arcagy.org';
        $key = '97a00d555519414ab380b720cb0d23b5';
        $keyLocation = $_ENV['SITE_URL'] . '/' . '97a00d555519414ab380b720cb0d23b5.txt';
        $urlList = $this->generateUrlLists();
        $response = $this->indexNowService->submitUrls($urlList, $host, $key, $keyLocation);

        return new JsonResponse($response);
    }

    private function generateUrlLists()
    {
        $urlList = [];

        //Articles
        $pagesArticles = $this->menuService->getMenusForSiteMap();
        foreach ($pagesArticles as $pagesResult) {
            foreach ($pagesResult as $page) {
                $urlList[] = $_ENV['SITE_URL'] . '/' . $page['slug'] . '.html/';
            }
        }
        //Pages CMS
        $pageCms = $this->globalService->getAllPagesCms();
        foreach ($pageCms['PagesCms'] as $key => $value) {
            $urlList[] = $_ENV['SITE_URL'] . '/cms/' . $value['url'];
        }
        //FAQ
        $faqRepository = $this->faqRepository->findBy(
            ['status' => true],
            ['createdAt' => 'DESC']
        );
        foreach ($faqRepository as $key => $value) {
            $urlList[] = $_ENV['SITE_URL'] . '/faq/' . $value->getId() . '-' . $value->getSlug();
        }
        //GLOSSAIRE
        $gloassaries = $this->glossaryRepository->findBy(['online' => true]);
        foreach ($gloassaries as $value) {
            $urlList[] = $_ENV['SITE_URL'] . '/glossaire/' . $value->getUrl() . '.html/';
        }
        return $urlList;

    }
}
