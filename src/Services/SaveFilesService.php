<?php

namespace App\Services;

use App\Entity\BannerPage;
use App\Entity\ImagesPage;
use App\Entity\MetasPage;
use Doctrine\ORM\EntityManagerInterface;

class SaveFilesService
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function saveImageMetas(MetasPage $entity, ?array $imagesName, ?string $action)
    {
        if ($action == 'edit') {
            $entity->setImg($imagesName['img'] ?? $entity->getImg());
            $entity->setImgRs($imagesName['imgRs'] ?? $entity->getImgRs());
        } else {
            $entity->setImg($imagesName['img'] ?? null);
            $entity->setImgRs($imagesName['imgRs'] ?? null);
        }

        $this->em->persist($entity);
        $this->em->flush();
    }

    public function saveImageMedia(ImagesPage $entity, ?array $imagesName, ?string $action)
    {
        if ($action == 'edit') {
            $entity->setUrl($imagesName['image'] ?? $entity->getUrl());
        } else {
            $entity->setUrl($imagesName['image'] ?? null);
        }

        $this->em->persist($entity);
        $this->em->flush();
    }
}
