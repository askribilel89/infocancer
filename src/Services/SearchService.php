<?php

namespace App\Services;

use App\Entity\ParagraphesPage;
use App\Repository\PageRepository;
use App\Repository\ParagraphesPageRepository;

class SearchService
{

    public function __construct(
        private ParagraphesPageRepository $paragraphesPageRepository,
        private MenuService $menuService,
        private PageRepository $pageRepository,
        private GlossaryService $glossaryService
    ) {
    }

    public function searchGlobalParags($query)
    {
        $totalOccurrencesPargs = 0;
        $result = [];
        $pargs = $this->menuService->getPageIsOnlineAndHasContenuAndWherePerIdNotNullAndOrderByNomberOccurenceOrLastModif($query);
        if ($pargs) {
            foreach ($pargs as $key => $p) {
                $pargs[$key]['slug'] = $this->menuService->getSlugPage($p['parent_id'], $p['url']);
                $pargs[$key]['content'] = $this->menuService->cleanAndTrimText($p["text"], 150);
                $totalOccurrencesPargs += $p['total_occurrences'];
            }
            $result = ['pargs' => $pargs, 'countPargs' => count($pargs), 'totalOccurrencesPargs' => $totalOccurrencesPargs];
        }
        return $result;
    }

    public function searchGlobalGlossaires($query)
    {
        $result = [];
        $totalOccurrencesGlossairies = 0;
        $glossaires = $this->glossaryService->getGlassariesIsOnlineAndHasContenuAndOrderByNomberOccurenceOrLastModif($query);
        if ($glossaires) {
            foreach ($glossaires as $key => $g) {
                //  $pargs[$key]['slug'] = $this->menuService->getSlugPage($p['parent_id'], $p['url']);
                $glossaires[$key]['content'] = $this->menuService->cleanAndTrimText($g["text"], 150);
                $totalOccurrencesGlossairies += $g['total_occurrences'];
            }
            $result = ['glossaire' => $glossaires, 'countGlossaire' => count($glossaires), 'totalOccurrencesGlossairies' => $totalOccurrencesGlossairies];
        }
        return $result;
    }
}
