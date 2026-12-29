<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\RedirectionsAutoRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RedirectionsAutoRepository::class)]
class RedirectionAuto
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    private ?string $oldUrl = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $newUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $addedFrom = null;

    public function __construct()
    {
        $this->createdAt = new DateTime('now');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOldUrl(): ?string
    {
        return $this->oldUrl;
    }

    public function setOldUrl(string $oldUrl): self
    {
        $this->oldUrl = $oldUrl;

        return $this;
    }

    public function getNewUrl(): ?string
    {
        return $this->newUrl;
    }

    public function setNewUrl(?string $newUrl): self
    {
        $this->newUrl = $newUrl;

        return $this;
    }

    public function getAddedFrom(): ?string
    {
        return $this->addedFrom;
    }

    public function setAddedFrom(?string $addedFrom): self
    {
        $this->addedFrom = $addedFrom;

        return $this;
    }
}
