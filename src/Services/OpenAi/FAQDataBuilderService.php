<?php

namespace App\Services\OpenAi;

use App\Repository\PageRepository;

class FAQDataBuilderService
{
    private PageRepository $pageRepository;

    public function __construct(
        PageRepository $pageRepository,
    ) {
        $this->pageRepository = $pageRepository;
    }

    public function getCancersTypes(): array
    {
        $result = [];

        // enfants directs de parentId = 4
        $cancerTypes = $this->pageRepository->findBy(
            [
                'parentId' => 4,
                'online' => 1
            ],
            ['libelle' => 'ASC']
        );

        foreach ($cancerTypes as $key => $cancerType) {
            $result[] = [
                'id' => $cancerType->getId(),
                'parent' => $cancerType->getParentId(),
                'title' => $cancerType->getLibelle(),
            ];

            $cancerTypeChildren = $this->pageRepository->findBy(
                [
                    'parentId' => $cancerType->getId(),
                    'online' => 1
                ],
                ['libelle' => 'ASC']
            );

            foreach ($cancerTypeChildren as $key => $cancerTypeChild) {
                $result[] = [
                    'id' => $cancerTypeChild->getId(),
                    'parent' => $cancerType->getId(),
                    'title' => '--- ' . $cancerTypeChild->getLibelle(),
                ];
            }
        }

        return $result;
    }

    public function getAdditionalInformation(): array
    {
        $result = [];

        $parents = $this->pageRepository->findBy(
            [
                'parentId' => ['5', '6'],
                'online' => 1
            ],
            ['libelle' => 'ASC']
        );
        // dd($parents);

        foreach ($parents as $key => $parent) {
            $result[] = [
                'id' => $parent->getId(),
                'parent' => $parent->getParentId(),
                'title' => $parent->getLibelle(),
            ];

            $children = $this->pageRepository->findBy(
                [
                    'parentId' => $parent->getId(),
                    'online' => 1
                ],
                ['libelle' => 'ASC']
            );
            if ($children) {
                foreach ($children as $key => $child) {
                    $result[] = [
                        'id' => $child->getId(),
                        'parent' => $parent->getId(),
                        'title' => '--- ' . $child->getLibelle(),
                    ];
                }
            }
        }

        return $result;
    }
}
