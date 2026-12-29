<?php
namespace App\Services\OpenAi;

use App\Entity\FAQ;
use App\Entity\FaqItem;
use App\Entity\Page;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class OpenAiFaqStorageService
{
    private EntityManagerInterface $em;
    private AsciiSlugger $slugger;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
        $this->slugger = new AsciiSlugger();
    }

    /**
     * @param array $faqContent  ex: ['title' => '...', 'faq' => [['question'=>'...', 'answer'=>'...'], ...]]
     * @param int[]|string[] $sources  // IDs d'Page (ints ou strings)
     */
    public function createPageFAQ(array $faqContent, array $sources): bool
    {
        $title = $faqContent['title'] ?? 'FAQ';
        $slug  = $this->slugger->slug($title)->lower();

        $faq = (new FAQ())
            ->setTitle($title)
            ->setSlug($slug)
            ->setMetaTitle($title)
            ->setMetaDescription($title)
            ->setOgImage(null)
            ->setStatus(false)
            ->setCreatedAt(new \DateTimeImmutable());

        foreach ($faqContent['faq'] as $index => $row) {
            $item = (new FaqItem())
                ->setQuestion($row['question'] ?? '')
                ->setAnswer($row['answer']   ?? '')
                ->setPosition((int) $index);

            $faq->addItem($item);
        }

        // Sources (ManyToMany Page)
        // - normalise les IDs (int)
        // - retire les doublons/vides
        $ids = array_values(array_unique(array_filter(array_map('intval', $sources))));
        if (!empty($ids)) {
            /** @var Page[] $menus */
            $menus = $this->em->getRepository(Page::class)->findBy(['id' => $ids]);
            foreach ($menus as $menu) {
                $faq->addSource($menu);
            }
        }

        $this->em->persist($faq);
        $this->em->flush();

        return true;
    }
}
