<?php

namespace App\Entity;

use App\Entity\Trait\Timestamps;
use App\Repository\LibRedirectRepository;
use Doctrine\ORM\Mapping as ORM;
use Vich\UploaderBundle\Mapping\Attribute as Vich;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;


#[ORM\Entity(repositoryClass: LibRedirectRepository::class)]
#[Vich\Uploadable]
class LibRedirect
{
    use Timestamps;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    #[ORM\Column(length: 255, nullable: true)]
    private ?string $file = null;

    #[Vich\UploadableField(mapping: 'filesRedirect', fileNameProperty: 'file')]
    #[Assert\File(
        maxSize: "20G",
        mimeTypes: ["application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"],
        mimeTypesMessage: "Please upload a valid XLSX file"
    )]
    /**
     * @var File
     */
    private $pathFile;

    public function __construct() {
        $this->createdAt = new \DateTime();
    }
    public function getId(): ?int
    {
        return $this->id;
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

    public function setPathFile(?File $file = null)
    {
        $this->pathFile = $file;
        if ($file) {
            $this->updatedAt = new \DateTime('now');
        }
    }

    public function getPathFile()
    {
        return $this->pathFile;
    }

}
