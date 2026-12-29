<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\MenuFooterRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: MenuFooterRepository::class)]
class MenuFooter
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $position = null;

    #[ORM\Column]
    private ?bool $status = null;

    #[ORM\OneToOne(cascade: ['persist'])]
    private ?Page $page = null;

    #[ORM\ManyToOne(inversedBy: 'menusFooter')]
    private ?Settings $settings = null;

    #[ORM\OneToMany(mappedBy: 'menuFooter', targetEntity: SubPageFooter::class, cascade: ["persist", "remove"], orphanRemoval: true)]
    #[ORM\OrderBy(["position" => "ASC"])]
    private Collection $subPages;

    public function __construct()
    {
        $this->createdAt = new DateTime();
        $this->status = true;
        $this->subPages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): self
    {
        $this->position = $position;

        return $this;
    }

    public function isStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getPage(): ?Page
    {
        return $this->page;
    }

    public function setPage(?Page $page): self
    {
        $this->page = $page;

        return $this;
    }

    public function getSettings(): ?Settings
    {
        return $this->settings;
    }

    public function setSettings(?Settings $settings): self
    {
        $this->settings = $settings;

        return $this;
    }

    /**
     * @return Collection<int, SubPageFooter>
     */
    public function getSubPages(): Collection
    {
        return $this->subPages;
    }

    public function addSubPage(SubPageFooter $subPage): self
    {
        if (!$this->subPages->contains($subPage)) {
            $this->subPages->add($subPage);
            $subPage->setMenuFooter($this);
        }

        return $this;
    }

    public function removeSubPage(SubPageFooter $subPage): self
    {
        if ($this->subPages->removeElement($subPage)) {
            // set the owning side to null (unless already changed)
            if ($subPage->getMenuFooter() === $this) {
                $subPage->setMenuFooter(null);
            }
        }

        return $this;
    }
}
