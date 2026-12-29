<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\EventSubscribe\EntitySubscribe;
use App\Helpers\GeneratePdf;
use App\Repository\ParagraphesPageRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Event\PreUpdateEventArgs;


#[ORM\Entity(repositoryClass: ParagraphesPageRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ParagraphesPage
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, length: 65535, nullable: true)]
    private ?string $text = null;

    #[ORM\Column(nullable: true)]
    private ?int $style = null;

    #[ORM\Column(nullable: true)]
    private ?bool $styleCouleur = null;

    #[ORM\Column(nullable: true)]
    private ?int $home = null;

    #[ORM\OneToMany(mappedBy: 'paragraphe', targetEntity: MediaPage::class, cascade: ["persist", "remove"])]
    #[ORM\OrderBy(["ordre" => "ASC"])]
    private Collection $images;

    #[ORM\ManyToOne(inversedBy: 'paragraphes')]
    #[ORM\JoinColumn(name: 'id_page', referencedColumnName: "id", nullable: false)]
    private ?Page $menu = null;

    #[ORM\Column(nullable: true)]
    private ?bool $toDownload = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $file = null;

    public function __construct()
    {
        $this->createdAt = new DateTime();
        $this->images = new ArrayCollection();
        $this->toDownload = false;
    }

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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): self
    {
        $this->text = $text;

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

    public function isStyleCouleur(): ?bool
    {
        return $this->styleCouleur;
    }

    public function setStyleCouleur(?bool $styleCouleur): self
    {
        $this->styleCouleur = $styleCouleur;

        return $this;
    }

    public function getHome(): ?int
    {
        return $this->home;
    }

    public function setHome(?int $home): self
    {
        $this->home = $home;

        return $this;
    }

    /**
     * @return Collection<int, MediaPage>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(MediaPage $image): self
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setParagraphe($this);
        }

        return $this;
    }

    public function removeImage(MediaPage $image): self
    {
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getParagraphe() === $this) {
                $image->setParagraphe(null);
            }
        }

        return $this;
    }

    public function getMenu(): ?Page
    {
        return $this->menu;
    }

    public function setMenu(?Page $menu): self
    {
        $this->menu = $menu;

        return $this;
    }

    public function isToDownload(): ?bool
    {
        return $this->toDownload;
    }

    public function setToDownload(?bool $toDownload): self
    {
        $this->toDownload = $toDownload;

        return $this;
    }

    public function getFile(): ?string
    {
        return $this->file;
    }

    public function setFile(?string $file): self
    {
        $this->file = $file;

        return $this;
    }


    /**
     * *generate pdf
     *
     * @param PreUpdateEventArgs $event
     * @return void
     */
    #[ORM\PreUpdate]
    public function onPreUpdate(PreUpdateEventArgs $event): void
    {
        if (
            $event->hasChangedField('title') || $event->hasChangedField('text')
            || $event->hasChangedField('images')
        ) {
            $this->updatedAt = new DateTime('now');
            if ($this->getFile()) {
                $filePath = __DIR__ . '/../../public/uploads/pdf/' . $this->getFile();
                if (file_exists($filePath)) {
                    unlink($filePath);
                    $this->setFile(null);
                } else {
                    return;
                }
            }
        }
    }

    #[ORM\PreRemove]
    public function onPreRemove(): void
    {
        if ($this->getFile()) {
            $filePath = __DIR__ . '/../../public/uploads/pdf/' . $this->getFile();
            if (file_exists($filePath)) {
                unlink($filePath);
            } else {
                return;
            }
        }
    }
}
