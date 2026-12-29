<?php

namespace App\Entity;

use App\Entity\Trait\GeneralInfo;
use App\Entity\Trait\Seo;
use App\Entity\Trait\Timestamps;
use App\Repository\CmsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CmsRepository::class)]
class Cms
{
    use GeneralInfo;
    use Seo;
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'cms', targetEntity: ContentCms::class, cascade: ["persist", "remove"],  orphanRemoval: true)]
    #[ORM\OrderBy(["ordre" => "ASC"])]
    private Collection $contents;

    public function __construct()
    {
        $this->contents = new ArrayCollection();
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

    public function addContent(ContentCms $content): self
    {
        if (!$this->contents->contains($content)) {
            $this->contents->add($content);
            $content->setCms($this);
        }

        return $this;
    }

    public function removeContent(ContentCms $content): self
    {
        if ($this->contents->removeElement($content)) {
            // set the owning side to null (unless already changed)
            if ($content->getCms() === $this) {
                $content->setCms(null);
            }
        }

        return $this;
    }
}
