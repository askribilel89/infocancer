<?php

namespace App\Entity;

use App\Repository\HomeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HomeRepository::class)]
class Home
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metaTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageSeo = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bannerPhoto = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $lastYearUpdateNews = null;

    public function __construct(){
        $this->lastYearUpdateNews = null;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMetaTitle(): ?string
    {
        return $this->metaTitle;
    }

    public function setMetaTitle(string $metaTitle): self
    {
        $this->metaTitle = $metaTitle;

        return $this;
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(string $metaDescription): self
    {
        $this->metaDescription = $metaDescription;

        return $this;
    }

    public function getImageSeo(): ?string
    {
        return $this->imageSeo;
    }

    public function setImageSeo(?string $imageSeo): self
    {
        $this->imageSeo = $imageSeo;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getBannerPhoto(): ?string
    {
        return $this->bannerPhoto;
    }

    public function setBannerPhoto(?string $bannerPhoto): self
    {
        $this->bannerPhoto = $bannerPhoto;

        return $this;
    }

    public function getLastYearUpdateNews(): ?\DateTimeInterface
    {
        return $this->lastYearUpdateNews;
    }

    public function setLastYearUpdateNews(\DateTimeInterface $lastYearUpdateNews): self
    {
        $this->lastYearUpdateNews = $lastYearUpdateNews;

        return $this;
    }
}
