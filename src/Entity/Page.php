<?php

namespace App\Entity;

use App\Repository\PageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PageRepository::class)]
class Page
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $libelle = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(nullable: true)]
    private ?string $parentId = null;

    #[ORM\Column(nullable: true)]
    private ?int $ordre = null;

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $pageType = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $lastModif = null;

    #[ORM\Column(nullable: true)]
    private ?bool $online = false;

    #[ORM\OneToMany(mappedBy: 'menu', targetEntity: ParagraphesPage::class, cascade: ["persist", "remove"], orphanRemoval: true)]
    #[ORM\OrderBy(["ordre" => "ASC"])]
    private Collection $paragraphes;

    #[ORM\ManyToOne(inversedBy: 'idPage', cascade: ["persist", "remove"])]
    #[ORM\JoinColumn(name: 'id_meta', referencedColumnName: "id")]

    private ?MetasPage $metas = null;

    #[ORM\Column(nullable: true)]
    private ?int $level = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $titleBanner = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descriptionBanner = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $positionText = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverImage = null;

    #[ORM\Column(length: 255, nullable: true)]

    private ?string $positionImage = null;

    #[ORM\Column]
    private ?int $nbrDuplicate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $firstSlug = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $secondSlug = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]

    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $updatedAT = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'pages')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $actionBy = null;

    #[ORM\OneToMany(mappedBy: 'menu', targetEntity: ElementsBlocFaq::class, cascade: ['persist', 'remove'])]
    #[ORM\OrderBy(["position" => "ASC"])]
    private Collection $elementsBlocFaqs;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $titleBlocFaq = null;

    #[ORM\Column(nullable: true)]
    private ?bool $showBlocFaq = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $summary = null;

    #[ORM\Column(nullable: true)]
    private ?bool $showSummary = null;

    #[ORM\Column(nullable: true)]
    private ?bool $preserveSummary = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $citation = null;

    public function __construct()
    {
        $this->paragraphes = new ArrayCollection();
        /*         $this->createdAt = new \DateTime('now');
        $this->lastModif = new \DateTime('now'); */
        $this->setNbrDuplicate(0);
        $this->elementsBlocFaqs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): self
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): self
    {
        $this->url = $url;

        return $this;
    }

    public function getParentId(): ?string
    {
        return $this->parentId;
    }

    public function setParentId(string $parentId): self
    {
        $this->parentId = $parentId;

        return $this;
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

    public function getPageType(): ?string
    {
        return $this->pageType;
    }

    public function setPageType(?string $pageType): self
    {
        $this->pageType = $pageType;

        return $this;
    }

    public function getLastModif(): ?\DateTimeInterface
    {
        return $this->lastModif;
    }

    public function setLastModif(?\DateTimeInterface $lastModif): self
    {
        if ($lastModif instanceof \DateTimeInterface) {
            $this->lastModif = $lastModif;
        } else {
            $this->lastModif = null;
        }

        return $this;
    }

    public function isOnline(): ?bool
    {
        return $this->online;
    }

    public function setOnline(?bool $online): self
    {
        $this->online = $online;

        return $this;
    }

    /**
     * @return Collection<int, ParagraphesPage>
     */
    public function getParagraphes(): Collection
    {
        // Récupérer les paragraphes
        $paragraphes = $this->paragraphes;

        // Vérifier si la collection de paragraphes n'est pas vide
        if ($paragraphes->isEmpty()) {
            return $paragraphes;
        }

        // Obtenir le dernier paragraphe
        $lastParagraphe = $paragraphes->last();

        // Vérifier si le titre du dernier paragraphe contient "mise à jour" en minuscules
        if (strpos(strtolower($lastParagraphe->getTitle()), 'mise à jour') !== false) {
            // Si c'est le cas, on le retire de la collection en utilisant `slice`
            // slice renvoie un tableau, on le transforme en ArrayCollection pour respecter le type
            $paragraphes = new ArrayCollection($paragraphes->slice(0, $paragraphes->count() - 1));
        }

        // Retourner la collection filtrée (qui est maintenant une instance de ArrayCollection)
        return $paragraphes;
    }

    public function addParagraphe(ParagraphesPage $paragraphe): self
    {
        if (!$this->paragraphes->contains($paragraphe)) {
            $this->paragraphes->add($paragraphe);
            $paragraphe->setMenu($this);
        }

        return $this;
    }

    public function removeParagraphe(ParagraphesPage $paragraphe): self
    {
        if ($this->paragraphes->removeElement($paragraphe)) {
            // set the owning side to null (unless already changed)
            if ($paragraphe->getMenu() === $this) {
                $paragraphe->setMenu(null);
            }
        }

        return $this;
    }

    public function getMetas(): ?MetasPage
    {
        return $this->metas;
    }

    public function setMetas(?MetasPage $metas): self
    {
        $this->metas = $metas;

        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(?int $level): self
    {
        $this->level = $level;

        return $this;
    }

    public function getTitleBanner(): ?string
    {
        return $this->titleBanner;
    }

    public function setTitleBanner(?string $titleBanner): self
    {
        $this->titleBanner = $titleBanner;

        return $this;
    }

    public function getDescriptionBanner(): ?string
    {
        return $this->descriptionBanner;
    }

    public function setDescriptionBanner(?string $descriptionBanner): self
    {
        $this->descriptionBanner = $descriptionBanner;

        return $this;
    }

    public function getPositionText(): ?string
    {
        return $this->positionText;
    }

    public function setPositionText(?string $positionText): self
    {
        $this->positionText = $positionText;

        return $this;
    }

    public function getCoverImage(): ?string
    {
        return $this->coverImage;
    }

    public function setCoverImage(?string $coverImage): self
    {
        $this->coverImage = $coverImage;

        return $this;
    }

    public function getPositionImage(): ?string
    {
        return $this->positionImage;
    }

    public function setPositionImage(?string $positionImage): self
    {
        $this->positionImage = $positionImage;

        return $this;
    }

    public function getNbrDuplicate(): ?int
    {
        return $this->nbrDuplicate;
    }

    public function setNbrDuplicate(int $nbrDuplicate): self
    {
        $this->nbrDuplicate = $nbrDuplicate;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAT(): ?\DateTimeInterface
    {
        return $this->updatedAT;
    }

    public function setUpdatedAT(?\DateTimeInterface $updatedAT): self
    {
        if ($updatedAT instanceof \DateTimeInterface) {
            $this->updatedAT = $updatedAT;
        } else {
            $this->updatedAT = null;
        }
        return $this;
    }

    public function getActionBy(): ?User
    {
        return $this->actionBy;
    }

    public function setActionBy(?User $actionBy): self
    {
        $this->actionBy = $actionBy;

        return $this;
    }

    public function getFirstSlug(): ?string
    {
        return $this->firstSlug;
    }

    public function setFirstSlug(?string $firstSlug): self
    {
        $this->firstSlug = $firstSlug;

        return $this;
    }

    public function getSecondSlug(): ?string
    {
        return $this->secondSlug;
    }

    public function setSecondSlug(?string $secondSlug): self
    {
        $this->secondSlug = $secondSlug;

        return $this;
    }

    public function __toString(): string
    {
        return $this->libelle ?? '';
    }

    /**
     * @return Collection<int, ElementsBlocFaq>
     */
    public function getElementsBlocFaqs(): Collection
    {
        return $this->elementsBlocFaqs;
    }

    public function addElementsBlocFaq(ElementsBlocFaq $elementsBlocFaq): static
    {
        if (!$this->elementsBlocFaqs->contains($elementsBlocFaq)) {
            $this->elementsBlocFaqs->add($elementsBlocFaq);
            $elementsBlocFaq->setMenu($this);
        }

        return $this;
    }

    public function removeElementsBlocFaq(ElementsBlocFaq $elementsBlocFaq): static
    {
        if ($this->elementsBlocFaqs->removeElement($elementsBlocFaq)) {
            // set the owning side to null (unless already changed)
            if ($elementsBlocFaq->getMenu() === $this) {
                $elementsBlocFaq->setMenu(null);
            }
        }

        return $this;
    }

    public function getTitleBlocFaq(): ?string
    {
        return $this->titleBlocFaq;
    }

    public function setTitleBlocFaq(?string $titleBlocFaq): static
    {
        $this->titleBlocFaq = $titleBlocFaq;

        return $this;
    }

    public function isShowBlocFaq(): ?bool
    {
        return $this->showBlocFaq;
    }

    public function setShowBlocFaq(?bool $showBlocFaq): static
    {
        $this->showBlocFaq = $showBlocFaq;

        return $this;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function isShowSummary(): ?bool
    {
        return $this->showSummary;
    }

    public function setShowSummary(?bool $showSummary): static
    {
        $this->showSummary = $showSummary;

        return $this;
    }

    public function isPreserveSummary(): ?bool
    {
        return $this->preserveSummary;
    }

    public function setPreserveSummary(?bool $preserveSummary): static
    {
        $this->preserveSummary = $preserveSummary;

        return $this;
    }

    public function getCitation(): ?string
    {
        return $this->citation;
    }

    public function setCitation(?string $citation): static
    {
        $this->citation = $citation;

        return $this;
    }
}
