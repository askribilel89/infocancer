<?php

namespace App\EventListener;

use HashSet;
use DateTime;
use DOMDocument;
use App\Entity\Cms;
use App\Entity\FAQ;
use SimpleXMLElement;
use PHPUnit\Exception;
use App\Entity\Page;
use App\Entity\Glossary;
use App\Services\MenuService;
use App\Services\GlobalService;
use App\Repository\FAQRepository;
use App\Repository\BlogPostRepository;
use App\Repository\GlossaryRepository;
use Symfony\Component\Routing\RouterInterface;
use Presta\SitemapBundle\Sitemap\Url\UrlConcrete;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Presta\SitemapBundle\Event\SitemapPopulateEvent;
use Presta\SitemapBundle\Service\UrlContainerInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityDeletedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;

class SitemapSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private MenuService $menuService,
        private RouterInterface $router,
        private GlobalService $globalService,
        private GlossaryRepository $glossaryRepository,
        private FAQRepository $faqRepository,
        private UrlGeneratorInterface $urlGenerator,
        private RequestStack $requestStack
    ) {

    }

    /**
     * @inheritdoc
     */
    public static function getSubscribedEvents() : array
    {
        return [
            SitemapPopulateEvent::class => 'populate',
            AfterEntityPersistedEvent::class => ['generateSitemapAfterCreate', 1],
            AfterEntityUpdatedEvent::class => ['generateSitemapAfterUpdate', 2],
            AfterEntityDeletedEvent::class => ['generateSitemapAfterDelete', 3],
        ];
    }

    public function generateSitemapAfterCreate(AfterEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Page) {
            if ($entity->isOnline()) {
                $xmlFile = 'sitemap.articles.xml';
                $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.articles.xml';
                self::ClearFileXml($xmlFile);
                self::GenerateSiteMapModel($xmlFile, $entity);
                self::updateLastModForFileXml($pathFileXml);
            }
        }

        if ($entity instanceof Cms) {
            if ($entity->isOnline()) {
                $xmlFile = 'sitemap.pages.xml';
                $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.pages.xml';
                self::ClearFileXml($xmlFile);
                self::GenerateSiteMapModel($xmlFile, $entity);
                self::updateLastModForFileXml($pathFileXml);
            }
        }

        if ($entity instanceof FAQ) {
            if ($entity->isStatus()) {
                $xmlFile = 'sitemap.faq.xml';
                $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.faq.xml';
                self::ClearFileXml($xmlFile);
                self::GenerateSiteMapModel($xmlFile, $entity);
                self::updateLastModForFileXml($pathFileXml);
            }
        }

        if ($entity instanceof Glossary) {
            if ($entity->isOnline()) {
                $xmlFile = 'sitemap.glossaire.xml';
                $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.glossaire.xml';
                self::ClearFileXml($xmlFile);
                self::GenerateSiteMapModel($xmlFile, $entity);
                self::updateLastModForFileXml($pathFileXml);
            }
        }
    }

    public function generateSitemapAfterUpdate(AfterEntityUpdatedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Page) {
            $xmlFile = 'sitemap.articles.xml';
            $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.articles.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
            self::updateLastModForFileXml($pathFileXml);
        }

        if ($entity instanceof Cms) {
            $xmlFile = 'sitemap.pages.xml';
            $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.pages.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
            self::updateLastModForFileXml($pathFileXml);
        }

        if ($entity instanceof FAQ) {
            $xmlFile = 'sitemap.faq.xml';
            $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.faq.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
            self::updateLastModForFileXml($pathFileXml);
        }

        if ($entity instanceof Glossary) {
            $xmlFile = 'sitemap.glossaire.xml';
            $pathFileXml = $_ENV['SITE_URL'] . '/sitemap.glossaire.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
            self::updateLastModForFileXml($pathFileXml);
        }
    }

    public function generateSitemapAfterDelete(AfterEntityDeletedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Page) {
            $xmlFile = 'sitemap.articles.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
        }

        if ($entity instanceof Cms) {
            $xmlFile = 'sitemap.pages.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
        }

        if ($entity instanceof FAQ) {
            $xmlFile = 'sitemap.faq.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
        }

        if ($entity instanceof Glossary) {
            $xmlFile = 'sitemap.glossaire.xml';
            self::ClearFileXml($xmlFile);
            self::GenerateSiteMapModel($xmlFile, $entity);
        }
    }

    /**
     * @param SitemapPopulateEvent $event
     */
    public function populate(SitemapPopulateEvent $event): void
    {
        $this->registerPagesUrls($event->getUrlContainer(), $event->getUrlGenerator());
    }

    /**
     * @param UrlContainerInterface $urls
     * @param UrlGeneratorInterface $router
     */
    public function registerPagesUrls(UrlContainerInterface $urls, UrlGeneratorInterface $router): void
    {
        $pages = $this->menuService->getMenusForSiteMap();
        foreach ($pages as $pagesResult) {
            $addedUrls = [];
            foreach ($pagesResult as $page) {
                $lastmod = null;
                $path = $_ENV['SITE_URL'] . '/' . $page['slug'] . '.html/';
                if (!in_array($path, $addedUrls)) {
                    if ($page['updatedAT']) {
                        if ($page['updatedAT'] instanceof DateTime) {
                            $lastmod = $page['updatedAT']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                        } elseif ($page['updatedAT']) {
                            $lastmod = date('Y-m-d\TH:i:s', strtotime($page['updatedAT'])); // Convert to a timestamp
                        }
                    } else {
                        if ($page['createdAt'] instanceof DateTime) {
                            $lastmod = $page['createdAt']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                        } elseif ($page['createdAt']) {
                            $lastmod = date('Y-m-d\TH:i:s', strtotime($page['createdAt'])); // Convert to a timestamp
                        }
                    }
                    $url = new UrlConcrete($path);
                    $url->setLastmod(new DateTime($lastmod));
                    $url->setPriority('0.8');
                    $urls->addUrl($url, 'articles');
                    $addedUrls[] = $path;
                }
            }
        }
        self::registerPagesCms($urls, $router);
    }


    private function registerPagesCms($urls, $router)
    {
        $pageCms = self::getAllPagesCmsOnline();
        self::registerPageContact($pageCms['infoPageContact'], $urls, $router);
        self::registerOtherPagesContact($pageCms['PagesCms'], $urls, $router);
        self::registerPagesGlossary($urls, $router);
    }

    private function getAllPagesCmsOnline()
    {
        return $this->globalService->getAllPagesCms();
    }

    private function registerPageContact($infoPageContact, UrlContainerInterface $urls, UrlGeneratorInterface $router)
    {

        try {
            $url = new UrlConcrete(
                $router->generate(
                    'cms_page',
                    ['url' => $infoPageContact['url']],
                    UrlGeneratorInterface::ABSOLUTE_URL
                )
            );

            $url->setChangefreq('monthly');
            $url->setLastmod(new DateTime(self::getDateLastMod($infoPageContact)));
            $url->setPriority('0.6');
            $urls->addUrl($url, 'pages');
        } catch (Exception $e) {
            dd('registerPageContact' . $e->getMessage());
        }
    }

    private function registerOtherPagesContact(
        $PagesCms,
        UrlContainerInterface $urls,
        UrlGeneratorInterface $router
    ) {
        try {
            foreach ($PagesCms as $key => $value) {
                $url = new UrlConcrete($_ENV['SITE_URL'] . '/cms/' . $value['url']);
                $url->setChangefreq('monthly');
                $url->setLastmod(new DateTime(self::getDateLastMod($value)));
                $url->setPriority('0.6');
                $urls->addUrl($url, 'pages');
            }
        } catch (Exception $e) {
            dd('registerOtherPagesContact' . $e->getMessage());
        }
    }

    private function registerPagesGlossary(UrlContainerInterface $urls, UrlGeneratorInterface $router)
    {

        try {
            $gloassaries = $this->glossaryRepository->findBy(['online' => true]);
            foreach ($gloassaries as $value) {

                $url = new UrlConcrete(
                    $_ENV['SITE_URL'] . '/glossaire/' . $value->getUrl() . '.html/'
                );
                $url->setChangefreq('monthly');
                $url->setLastmod(new DateTime(self::getDateLastMod($value)));
                $url->setPriority('0.7');
                $urls->addUrl($url, 'glossaire');
            }
        } catch (Exception $e) {
            dd('registerOtherPagesContact' . $e->getMessage());
        }
    }

    private function ClearFileXml($filePath)
    {
        // Charger le contenu XML existant
        $dom = new DOMDocument();
        $dom->load($filePath);

        // Supprimer tous les éléments <url>
        $urls = $dom->getElementsByTagName('url');
        while ($urls->length > 0) {
            $url = $urls->item(0);
            $url->parentNode->removeChild($url);
        }
        // Enregistrer les modifications dans le fichier XML
        $dom->save($filePath);
    }

    private function GenerateSiteMapModel($filePath, $entity)
    {
        // Charger le contenu XML existant
        $xmlContent = file_get_contents($filePath);
        // Créer un objet SimpleXMLElement à partir du contenu XML
        $xml = new SimpleXMLElement($xmlContent);
        // Créer un nouvel élément <url>
        if ($entity instanceof Page) {
            $pages = $this->menuService->getMenusForSiteMap();
            foreach ($pages as $pagesResult) {
                foreach ($pagesResult as $page) {
                    $newUrl = $xml->addChild('url');
                    $newUrl->addChild('loc', $_ENV['SITE_URL'] . '/' . $page['slug'] . '.html/');
                    //$newUrl->addChild('lastmod', date('Y-m-d H:i:s'));
                    $newUrl->addChild('lastmod', self::getDateLastMod($page));
                    $newUrl->addChild('changefreq', 'weekly');
                    $newUrl->addChild('priority', '0.9');
                }
            }
        }

        if ($entity instanceof Cms) {
            $pageCms = self::getAllPagesCmsOnline();
            //PagesCms
            foreach ($pageCms['PagesCms'] as $key => $value) {
                $newUrl = $xml->addChild('url');
                $newUrl->addChild('loc', $_ENV['SITE_URL'] . '/cms/' . $value['url']);
                $newUrl->addChild('lastmod', self::getDateLastMod($value));
                $newUrl->addChild('changefreq', 'monthly');
                $newUrl->addChild('priority', '0.6');
            }
        }

        if ($entity instanceof FAQ) {
            $faqRepository = $this->faqRepository->findBy(
                ['status' => true],
                ['createdAt' => 'DESC']
            );

            foreach ($faqRepository as $key => $value) {
                // $page_url = $this->urlGenerator->generate('faq_page', [
                //     'id'   => $value->getId(),
                //     'slug' => $value->getSlug(),
                // ]);

                $date = $value->getUpdatedAt() ?? $value->getCreatedAt();
                $lastmod = $date->format(DATE_W3C);

                $newUrl = $xml->addChild('url');
                $newUrl->addChild('loc', $_ENV['SITE_URL'] . '/faq/' . $value->getId() . '-' .$value->getSlug());
                $newUrl->addChild('lastmod', $lastmod);
                $newUrl->addChild('changefreq', 'monthly');
                $newUrl->addChild('priority', '0.9');
            }
        }

        if ($entity instanceof Glossary) {
            $gloassaries = $this->glossaryRepository->findBy(['online' => true]);
            foreach ($gloassaries as $value) {
                $newUrl = $xml->addChild('url');
                $newUrl->addChild('loc', $_ENV['SITE_URL'] . '/glossaire/' . $value->getUrl() . '.html/');
                $newUrl->addChild('lastmod', self::getDateLastMod($value));
                $newUrl->addChild('changefreq', 'monthly');
                $newUrl->addChild('priority', '0.6');
            }
        }

        // Enregistrer les modifications dans le fichier XML
        $xml->asXML($filePath);
    }

    private function updateLastModForFileXml($pathFileXml)
    {
        $filePath = 'sitemap.xml'; // Replace this with the path to your XML file
        $xml = simplexml_load_file($filePath);
        if ($xml) {
            // Get the current date and time in the desired format
            $currentDateTime = date("Y-m-d\TH:i:sP"); // Example format: 2023-12-19T12:30:00+01:00

            // Update the desired <lastmod> tag
            foreach ($xml->sitemap as $sitemap) {
                if ((string) $sitemap->loc === $pathFileXml) {
                    $sitemap->lastmod = $currentDateTime;
                }
            }

            // Save the updated XML back to the file
            $xml->asXML($filePath);
            // echo 'lastmod updated successfully.';
        } else {
            echo 'Failed to load XML file.';
        }
    }

    private function getDateLastMod($data)
    {
        $lastmod = date("Y-m-d\TH:i:sP");
        if ($data instanceof Glossary) {
            if ($data->getUpdatedAt()) {
                if ($data->getUpdatedAt() instanceof DateTime) {
                    $lastmod = $data->getUpdatedAt()->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                } elseif ($data->getUpdatedAt()) {
                    $lastmod = date('Y-m-d\TH:i:s', strtotime($data->getUpdatedAt())); // Convert to a timestamp
                }
                return $lastmod;
            }
            if ($data->getCreatedAt()) {
                if ($data->getCreatedAt() instanceof DateTime) {
                    $lastmod = $data->getCreatedAt()->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                } elseif ($data->getCreatedAt()) {
                    $lastmod = date('Y-m-d\TH:i:s', strtotime($data->getCreatedAt())); // Convert to a timestamp
                }
                return $lastmod;
            }
        } else {
            if (array_key_exists('updatedAT', $data)) {
                if ($data['updatedAT']) {
                    if ($data['updatedAT'] instanceof DateTime) {
                        $lastmod = $data['updatedAT']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                    } elseif ($data['updatedAT']) {
                        $lastmod = date('Y-m-d\TH:i:s', strtotime($data['updatedAT'])); // Convert to a timestamp
                    }
                    return $lastmod;
                }
            } else {
                if ($data['updatedAt']) {
                    if ($data['updatedAt'] instanceof DateTime) {
                        $lastmod = $data['updatedAt']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                    } elseif ($data['updatedAt']) {
                        $lastmod = date('Y-m-d\TH:i:s', strtotime($data['updatedAt'])); // Convert to a timestamp
                    }
                    return $lastmod;
                }
            }
            if ($data['createdAt']) {
                if ($data['createdAt'] instanceof DateTime) {
                    $lastmod = $data['createdAt']->format('Y-m-d\TH:i:sP'); // Format as required for XML (ISO 8601)
                } elseif ($data['createdAt']) {
                    $lastmod = date('Y-m-d\TH:i:s', strtotime($data['createdAt'])); // Convert to a timestamp
                }
                return $lastmod;
            }
        }


        return $lastmod;
    }
}