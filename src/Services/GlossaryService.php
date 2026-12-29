<?php

namespace App\Services;

use App\Repository\GlossaryRepository;

class GlossaryService
{

    public function __construct(private GlossaryRepository $glossaryRepository){}

    public function getBeradcrumbGlossaire() {
        return $this->glossaryRepository->getGlossaryGlossaireWithOrderUrlAsc(); //
    }

    public function getSeoPageAndContent($critere, $url)
    {
        return $this->glossaryRepository->getSeoPageAndContent($critere, $url);
    }
    
    public function getGlassariesIsOnlineAndHasContenuAndOrderByNomberOccurenceOrLastModif($query) {
        return $this->glossaryRepository->findGlossaireIsOnlineAndHasContenuAndOrderByNomberOccurenceOrLastModif($query);

    }

}
