<?php

namespace App\Entity;

use App\Repository\MediaPageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MediaPageRepository::class)]
class MediaPage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordre = null;

    #[ORM\Column(length: 200, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(nullable: true)]
    private ?int $style = null;

    #[ORM\Column(nullable: true)]
    private ?bool $nonPopup = null;


    #[ORM\ManyToOne(inversedBy: 'images')]
    #[ORM\JoinColumn(name: 'paragraphe_id', referencedColumnName: "id", onDelete: "CASCADE")]
    private ?ParagraphesPage $paragraphe = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageMedia = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $legendeImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nameImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $altImage = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagePopUp = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(?int $ordre): self
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getStyle(): ?int
    {
        return $this->style;
    }

    public function setStyle(?int $style): self
    {
        $this->style = $style;

        return $this;
    }

    public function isNonPopup(): ?bool
    {
        return $this->nonPopup;
    }

    public function setNonPopup(?bool $nonPopup): self
    {
        $this->nonPopup = $nonPopup;

        return $this;
    }

    public function getParagraphe(): ?ParagraphesPage
    {
        return $this->paragraphe;
    }

    public function setParagraphe(?ParagraphesPage $paragraphe): self
    {
        $this->paragraphe = $paragraphe;

        return $this;
    }

    public function getImageMedia(): ?string
    {
        return $this->imageMedia;
    }

    public function setImageMedia(?string $imageMedia): self
    {
        $this->imageMedia = $imageMedia;

        return $this;
    }

    public function getLegendeImage(): ?string
    {
        return $this->legendeImage;
    }

    public function setLegendeImage(?string $legendeImage): self
    {
        $this->legendeImage = $legendeImage;

        return $this;
    }

    public function getNameImage(): ?string
    {
        return $this->nameImage;
    }

    public function setNameImage(?string $nameImage): self
    {
        $this->nameImage = $nameImage;

        return $this;
    }

    public function getAltImage(): ?string
    {
        return $this->altImage;
    }

    public function setAltImage(?string $altImage): self
    {
        $this->altImage = $altImage;

        return $this;
    }

    public function getImagePopUp(): ?string
    {
        return $this->imagePopUp;
    }

    public function setImagePopUp(?string $imagePopUp): self
    {
        $this->imagePopUp = $imagePopUp;

        return $this;
    }
}
