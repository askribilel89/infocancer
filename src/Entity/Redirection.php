<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\RedirectionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: RedirectionRepository::class)]
class Redirection
{
    use Timestamps;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

      #[Assert\Url(
        protocols: ['https'],
    )]
    #[ORM\Column(length: 255)]
    private ?string $sourceUrl = null;

      #[Assert\Url(
        protocols: ['http', 'https'],
    )]
    #[ORM\Column(length: 255)]
    private ?string $destinationUrl = null;

    public function __construct(){
        $this->createdAt = new \DateTime();
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSourceUrl(): ?string
    {
        return $this->sourceUrl;
    }

    public function setSourceUrl(string $sourceUrl): self
    {
        $this->sourceUrl = $sourceUrl;

        return $this;
    }

    public function getDestinationUrl(): ?string
    {
        return $this->destinationUrl;
    }

    public function setDestinationUrl(string $destinationUrl): self
    {
        $this->destinationUrl = $destinationUrl;

        return $this;
    }
}
