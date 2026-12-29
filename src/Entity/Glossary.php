<?php

namespace App\Entity;

use App\Entity\Trait\Seo;
use DateTime;
use App\Entity\ContentGlossary;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Trait\GeneralInfo;
use App\Entity\Trait\Timestamps;
use App\Repository\GlossaryRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;


#[ORM\Entity(repositoryClass: GlossaryRepository::class)]
class Glossary
{
    use GeneralInfo;
    use Seo;
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'glossaries', targetEntity: ContentGlossary::class, cascade: ["persist", "remove"],  orphanRemoval: true)]
    #[ORM\OrderBy(["ordre" => "ASC"])]
    private Collection $contents;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $lastModif = null;

    public function __construct()
    {
        $this->contents = new ArrayCollection();
        $this->lastModif = new DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection<int, ContentCms>
     */
    public function getContents(): Collection
    {
        return $this->contents;
    }

    public function addContent(ContentGlossary $content): self
    {
        if (!$this->contents->contains($content)) {
            $this->contents->add($content);
            $content->setCms($this);
        }

        return $this;
    }

    public function removeContent(ContentGlossary $content): self
    {
        if ($this->contents->removeElement($content)) {
            // set the owning side to null (unless already changed)
            if ($content->getCms() === $this) {
                $content->setCms(null);
            }
        }

        return $this;
    }

    public function getLastModif(): ?\DateTimeInterface
    {
        return $this->lastModif;
    }

    public function setLastModif(?\DateTimeInterface $lastModif): self
    {
        $this->lastModif = $lastModif;

        return $this;
    }
}
