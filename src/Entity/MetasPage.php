<?php

namespace App\Entity;

use App\Repository\MetasPageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;


#[ORM\Entity(repositoryClass: MetasPageRepository::class)]
class MetasPage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $titleRs = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descr = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descrRs = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $kw = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $img = null;

    /**
     * @var File
     */
    private $imageFile;
    /**
     * @var File
     */
    private $imageRsFile;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $imgRs = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $urlImg = null;

    #[ORM\OneToMany(mappedBy: 'metas', targetEntity: Page::class)]
    private Collection $idPage;

    public function __construct()
    {
        $this->idPage = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getTitleRs(): ?string
    {
        return $this->titleRs;
    }

    public function setTitleRs(?string $titleRs): self
    {
        $this->titleRs = $titleRs;

        return $this;
    }

    public function getDescr(): ?string
    {
        return $this->descr;
    }

    public function setDescr(?string $descr): self
    {
        $this->descr = $descr;

        return $this;
    }

    public function getDescrRs(): ?string
    {
        return $this->descrRs;
    }

    public function setDescrRs(?string $descrRs): self
    {
        $this->descrRs = $descrRs;

        return $this;
    }

    public function getKw(): ?string
    {
        return $this->kw;
    }

    public function setKw(?string $kw): self
    {
        $this->kw = $kw;

        return $this;
    }

    public function getImg(): ?string
    {
        return $this->img;
    }

    public function setImg(?string $img): self
    {
        $this->img = $img;

        return $this;
    }

    public function getImgRs(): ?string
    {
        return $this->imgRs;
    }

    public function setImgRs(?string $imgRs): self
    {
        $this->imgRs = $imgRs;

        return $this;
    }

    public function getUrlImg(): ?string
    {
        return $this->urlImg;
    }

    public function setUrlImg(?string $urlImg): self
    {
        $this->urlImg = $urlImg;

        return $this;
    }

    /**
     * @return Collection<int, Page>
     */
    public function getIdPage(): Collection
    {
        return $this->idPage;
    }

    public function addIdPage(Page $idPage): self
    {
        if (!$this->idPage->contains($idPage)) {
            $this->idPage->add($idPage);
            $idPage->setMetas($this);
        }

        return $this;
    }

    public function removeIdPage(Page $idPage): self
    {
        if ($this->idPage->removeElement($idPage)) {
            // set the owning side to null (unless already changed)
            if ($idPage->getMetas() === $this) {
                $idPage->setMetas(null);
            }
        }

        return $this;
    }

    public function setImageFile(?File $imageFile = null)
    {
        $this->imageFile = $imageFile;

    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageRsFile(?File $imageRsFile = null)
    {
        $this->imageRsFile = $imageRsFile;

    }

    public function getImageRsFile(): ?File
    {
        return $this->imageRsFile;
    }

    public function __toString(): string {
        return $this->title ?? '';
    }
}
