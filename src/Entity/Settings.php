<?php

namespace App\Entity;

use App\Repository\SettingsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Vich\UploaderBundle\Mapping\Attribute as Vich;
use Symfony\Component\HttpFoundation\File\UploadedFile;


#[ORM\Entity(repositoryClass: SettingsRepository::class)]
#[Vich\Uploadable]
class Settings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $footerDescription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkFb = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkInstagram = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkTwitter = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logoOne = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logoTwo = null;

    #[Vich\UploadableField(mapping: 'images', fileNameProperty: 'logoOne')]
    /**
     * @var File
     */
    private $logoFileOne;

    #[Vich\UploadableField(mapping: 'images', fileNameProperty: 'logoTwo')]
    /**
     * @var File
     */
    private $logoFileTwo;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $cookieDescription = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $cookieButton = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $cookieLink = null;

    #[ORM\Column(length: 255)]
    private ?string $LinkToHelp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $altImageOne = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkImageOne = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $altImageTwo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkImageTwo = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $sentenceChecked = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $sentenceFormContact = null;

    #[ORM\OneToMany(mappedBy: 'settings', targetEntity: MenuFooter::class, cascade: ["persist", "remove"], orphanRemoval : true)]
    #[ORM\OrderBy(["position" => "ASC"])]

    private Collection $menusFooter;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $faqTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $faqDescription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $faqMetaTitle = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $faqMetaDescription = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $faqGenerationPrompt = null;


    public function __construct()
    {
        $this->menusFooter = new ArrayCollection();
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFooterDescription(): ?string
    {
        return $this->footerDescription;
    }

    public function setFooterDescription(?string $footerDescription): self
    {
        $this->footerDescription = $footerDescription;

        return $this;
    }

    public function getLinkFb(): ?string
    {
        return $this->linkFb;
    }

    public function setLinkFb(?string $linkFb): self
    {
        $this->linkFb = $linkFb;

        return $this;
    }

    public function getLinkInstagram(): ?string
    {
        return $this->linkInstagram;
    }

    public function setLinkInstagram(?string $linkInstagram): self
    {
        $this->linkInstagram = $linkInstagram;

        return $this;
    }

    public function getLinkTwitter(): ?string
    {
        return $this->linkTwitter;
    }

    public function setLinkTwitter(?string $linkTwitter): self
    {
        $this->linkTwitter = $linkTwitter;

        return $this;
    }

    public function getLogoOne(): ?string
    {
        return $this->logoOne;
    }

    public function setLogoOne(?string $logoOne): self
    {
        $this->logoOne = $logoOne;

        return $this;
    }

    public function getLogoTwo(): ?string
    {
        return $this->logoTwo;
    }

    public function setLogoTwo(?string $logoTwo): self
    {
        $this->logoTwo = $logoTwo;

        return $this;
    }

    public function setLogoFileOne(?File $logoFileOne = null)
    {
        $this->logoFileOne = $logoFileOne;
    }

    public function getLogoFileOne(): ?File
    {
        return $this->logoFileOne;
    }

    public function setLogoFileTwo(?File $logoFileTwo = null)
    {
        $this->logoFileTwo = $logoFileTwo;
    }

    public function getLogoFileTwo(): ?File
    {
        return $this->logoFileTwo;
    }

    public function getCookieDescription(): ?string
    {
        return $this->cookieDescription;
    }

    public function setCookieDescription(?string $cookieDescription): self
    {
        $this->cookieDescription = $cookieDescription;

        return $this;
    }

    public function getCookieButton(): ?string
    {
        return $this->cookieButton;
    }

    public function setCookieButton(?string $cookieButton): self
    {
        $this->cookieButton = $cookieButton;

        return $this;
    }

    public function getCookieLink(): ?string
    {
        return $this->cookieLink;
    }

    public function setCookieLink(?string $cookieLink): self
    {
        $this->cookieLink = $cookieLink;

        return $this;
    }

    public function getLinkToHelp(): ?string
    {
        return $this->LinkToHelp;
    }

    public function setLinkToHelp(string $LinkToHelp): self
    {
        $this->LinkToHelp = $LinkToHelp;

        return $this;
    }

    public function getAltImageOne(): ?string
    {
        return $this->altImageOne;
    }

    public function setAltImageOne(?string $altImageOne): self
    {
        $this->altImageOne = $altImageOne;

        return $this;
    }

    public function getLinkImageOne(): ?string
    {
        return $this->linkImageOne;
    }

    public function setLinkImageOne(?string $linkImageOne): self
    {
        $this->linkImageOne = $linkImageOne;

        return $this;
    }

    public function getAltImageTwo(): ?string
    {
        return $this->altImageTwo;
    }

    public function setAltImageTwo(?string $altImageTwo): self
    {
        $this->altImageTwo = $altImageTwo;

        return $this;
    }

    public function getLinkImageTwo(): ?string
    {
        return $this->linkImageTwo;
    }

    public function setLinkImageTwo(?string $linkImageTwo): self
    {
        $this->linkImageTwo = $linkImageTwo;

        return $this;
    }

    public function getSentenceChecked(): ?string
    {
        return $this->sentenceChecked;
    }

    public function setSentenceChecked(string $sentenceChecked): static
    {
        $this->sentenceChecked = $sentenceChecked;

        return $this;
    }

    public function getSentenceFormContact(): ?string
    {
        return $this->sentenceFormContact;
    }

    public function setSentenceFormContact(string $sentenceFormContact): static
    {
        $this->sentenceFormContact = $sentenceFormContact;

        return $this;
    }

    /**
     * @return Collection<int, MenuFooter>
     */
    public function getMenusFooter(): Collection
    {
        return $this->menusFooter;
    }

    public function addMenusFooter(MenuFooter $menusFooter): self
    {
        if (!$this->menusFooter->contains($menusFooter)) {
            $this->menusFooter->add($menusFooter);
            $menusFooter->setSettings($this);
         

        }

        return $this;
    }

    public function removeMenusFooter(MenuFooter $menusFooter): self
    {
        if ($this->menusFooter->removeElement($menusFooter)) {
            // set the owning side to null (unless already changed)
            if ($menusFooter->getSettings() === $this) {
                $menusFooter->setSettings(null);
            }
        }

        return $this;
    }

    public function getMenusFooterToArray(): array
    {
        return $this->getMenusFooter()->toArray();
    }

    public function getFaqTitle(): ?string
    {
        return $this->faqTitle;
    }

    public function setFaqTitle(?string $faqTitle): static
    {
        $this->faqTitle = $faqTitle;

        return $this;
    }

    public function getFaqDescription(): ?string
    {
        return $this->faqDescription;
    }

    public function setFaqDescription(?string $faqDescription): static
    {
        $this->faqDescription = $faqDescription;

        return $this;
    }

    public function getFaqMetaTitle(): ?string
    {
        return $this->faqMetaTitle;
    }

    public function setFaqMetaTitle(?string $faqMetaTitle): static
    {
        $this->faqMetaTitle = $faqMetaTitle;

        return $this;
    }

    public function getFaqMetaDescription(): ?string
    {
        return $this->faqMetaDescription;
    }

    public function setFaqMetaDescription(?string $faqMetaDescription): static
    {
        $this->faqMetaDescription = $faqMetaDescription;

        return $this;
    }

    public function getFaqGenerationPrompt(): ?string
    {
        return $this->faqGenerationPrompt;
    }

    public function setFaqGenerationPrompt(?string $faqGenerationPrompt): static
    {
        $this->faqGenerationPrompt = $faqGenerationPrompt;

        return $this;
    }
}
