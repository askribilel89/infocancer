<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\ContentGlossaryRepository;
use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Event\PreUpdateEventArgs;


#[ORM\Entity(repositoryClass: ContentGlossaryRepository::class)]

#[ORM\HasLifecycleCallbacks]

class ContentGlossary
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $ordre = null;

    #[ORM\Column(length: 255, nullable :true)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $text = null;


    #[ORM\Column(nullable: true)]
    private ?bool $toDownload = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $file = null;

    #[ORM\ManyToOne(inversedBy: 'contents')]
    #[ORM\JoinColumn(referencedColumnName: "id")]
    private ?Glossary $glossaries = null;

    public function __construct() 
    {
        $this->createdAt = new DateTime();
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

    public function setOrdre(int $ordre): self
    {
        $this->ordre = $ordre;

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

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): self
    {
        $this->text = $text;

        return $this;
    }

    public function getCms(): ?Glossary
    {
        return $this->glossaries;
    }

    public function setCms(?Glossary $glossaries): self
    {
        $this->glossaries = $glossaries;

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

    #[ORM\PreUpdate]
    public function onPreUpdate(PreUpdateEventArgs $event): void
    {
        if (
            $event->hasChangedField('title') || $event->hasChangedField('text')
        ) {
            $this->updatedAt = new DateTime('now');
            if ($this->getFile()) {
                $filePath = __DIR__ . '/../../public/uploads/pdf/glossaire/' . $this->getFile();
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
            $filePath = __DIR__ . '/../../public/uploads/pdf/glossaire/' . $this->getFile();
            if (file_exists($filePath)) {
                unlink($filePath);
            } else {
                return;
            }
        }
    }

}

