<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\SubPageFooterRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubPageFooterRepository::class)]
class SubPageFooter
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $position = null;

    #[ORM\OneToOne(cascade: ['persist'])]
    private ?Page $page = null;

    #[ORM\ManyToOne(inversedBy: 'subPages')] // MENUfOOTER
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: "id", onDelete: "CASCADE")]
    private ?MenuFooter $menuFooter = null;


    public function __construct()
    {
        $this->createdAt = new DateTime();
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    
    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(?int $position): self
    {
        $this->position = $position;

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

    public function getMenuFooter(): ?MenuFooter
    {
        return $this->menuFooter;
    }

    public function setMenuFooter(?MenuFooter $menuFooter): self
    {
        $this->menuFooter = $menuFooter;

        return $this;
    }

 
}
