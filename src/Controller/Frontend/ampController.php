<?php

namespace App\Controller\Frontend;

use App\Repository\HomeRepository;
use App\Services\SearchService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class ampController extends AbstractController
{
    public function __construct(private HomeRepository $homeRepository, private SearchService $searchService)
    {
    }


    #[Route('/amp/', name: 'amp_page', methods: ['GET', 'POST'])]
    public function ampPage()
    {
        return $this->render('Frontend/Pages/amp/index.html.twig', [
            'infoHomePage' => $this->homeRepository->findByIdAsArray(1),
        ]);
    }

    #[Route('/searche/', name: 'search_amp')]

    public function searchAmp(Request $request, int $page = 1)
    {
        $countPargs = 0;
        $countGlossaire = 0;
        $mergeResult = [];
        $dataPargs = [];
        $glossaires = [];
        $origQuery = strtolower($request->query->get('search')['query']);
        $query = strtolower(str_replace("'", "\\'", $request->query->get('search')['query']));
        $dataPargs = $this->searchService->searchGlobalParags($query);
        if (!empty($dataPargs)) {
            $countPargs = $dataPargs['countPargs'];
            if (!empty($dataPargs['pargs'])) {
                foreach ($dataPargs['pargs'] as $key => $p) {
                    $route[$key] = $_ENV['SITE_URL'] . '/' . $p['slug'] . '.html/';
                    $mergeResult[] = ['slug' => $p['slug'], 'parentLibelle' => $p['parent_libelle'], 'libelle' => $p['libelle'], 'content' => $p['content'], 'route' => $route[$key], 'class' => 'bg-orange'];
                }
            }
        }
        $glossaires = $this->searchService->searchGlobalGlossaires($query);
        if (!empty($glossaires)) {
            $countGlossaire = $glossaires['countGlossaire'];
            if (!empty($glossaires['glossaire'])) {
                foreach ($glossaires['glossaire'] as $key => $g) {
                    $route[$key] = $this->generateUrl('glossary_item', ['slug' => $g['url']]);
                    $mergeResult[] = ['slug' => $g['url'], 'parentLibelle' => 'Glossaire', 'libelle' => $g['title'], 'content' => $g['content'], 'route' => $route[$key], 'class' => 'bg-orange-low'];
                }
            }
        }
        $itemsPerPage = 20;
        $items = $mergeResult;
        // range(1, 80); // Your array of 80 items

        $totalItems = count($mergeResult);
        $totalPages = ceil($totalItems / $itemsPerPage);

        $offset = ($page - 1) * $itemsPerPage;
        $pagedItems = array_slice($items, $offset, $itemsPerPage);
        $paginationUrls = [];

        // Calculate next and previous page numbers
        $nextPage = $page + 1;
        $prevPage = $page - 1;
        $nextPage = ($nextPage > $totalPages) ? null : $nextPage;
        $prevPage = ($prevPage < 1) ? null : $prevPage;

        // Generate URLs for next and previous pages
        $nextPageUrl = ($nextPage !== null) ? $this->generateUrl('search_paginate', ['query' => $query, 'page' => $nextPage]) : null;
        $prevPageUrl = ($prevPage !== null) ? $this->generateUrl('search_paginate', ['query' => $query, 'page' => $prevPage]) : null;

        // Calculate the range of page numbers to show in pagination
        $paginationRange = 3; // You can adjust this as needed
        $startPage = max(1, $page - $paginationRange);
        $endPage = min($totalPages, $page + $paginationRange);

        for ($i = $startPage; $i <= $endPage; $i++) {
            $paginationUrls[$i] = $this->generateUrl('search_paginate', ['query' => $query, 'page' => $i]);
        }

        for ($i = 1; $i <= $totalPages; $i++) {
            $paginationUrls[$i] = $this->generateUrl('search_paginate', ['query' => $query, 'page' => $i]);
        }
        return $this->render('Frontend/Pages/search/index.html.twig', [
            'pargs' => $dataPargs,
            'glossaires' => $glossaires,
            'countPargs' => $countPargs,
            'countGlossaire' => $countGlossaire,
            'term' => $origQuery,
            'mergeResult' => $mergeResult,
            'items' => $pagedItems,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'paginationUrls' => $paginationUrls,
            'nextPage' => $nextPage,
            'prevPage' => $prevPage,
            'nextPageUrl' => $nextPageUrl,
            'prevPageUrl' => $prevPageUrl,
            'startPage' => $startPage,
            'endPage' => $endPage,
        ]);
    }
}
