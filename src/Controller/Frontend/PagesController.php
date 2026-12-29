<?php

namespace App\Controller\Frontend;

use App\Controller\Backend\PageCrudController;
use App\Entity\ParagraphesPage;
use App\Entity\RedirectionAuto;
use App\Helpers\GeneratePdf;
use App\Repository\ContentGlossaryRepository;
use App\Repository\GlossaryRepository;
use App\Repository\PageRepository;
use App\Repository\ParagraphesPageRepository;
use App\Repository\RedirectionsAutoRepository;
use App\Services\MenuService;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use App\Services\HomeService;
use App\Services\ScientificPage;
use DateTime;
use DOMDocument;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\KernelInterface;
use Dompdf\Options;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Dompdf\Dompdf;
use Dompdf\Options as DompdfOptions;
use DOMXPath;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use finfo;
use Symfony\Component\DomCrawler\Crawler;
use Twig\Environment;

class PagesController extends AbstractController
{
    public function __construct(
        private ScientificPage $scientificPage,
        private HomeService $homeService,
        private PageRepository $pageRepository,
        private MenuService $menuService,
        private EntityManagerInterface $em,
        private Security $security,
        private RedirectionsAutoRepository $redirectionsAutoRepository,
        private ParagraphesPageRepository $paragraphesPageRepository,
        private KernelInterface $kernel,
        private Environment $twig,
        private ParameterBagInterface $params,
        private GlossaryRepository $glossaryRepository,
        private ContentGlossaryRepository $contentGlossaryRepository,
        private AdminUrlGenerator $adminUrlGenerator,
        private GeneraleController $generaleController
    ) {
    }

    /**
     * D'abord , je prend l'URL , et je vais de chrcher dans la table RedirectionAuto" , si je trouvve , je fais la redirection automatique 301 
     * Si n'existe pas , je fais le traitement de fonction , dans le cas qui tombe dans la page 404 
     * 
     */
    public function getScientificPage(string $slug): Response
    {
        try {
            $userAuthenticated = $this->security->getUser();
            //firts find if exist redirection or non
            $redirectionExist = $this->redirectionsAutoRepository->findFailedRedirection(self::checkUrlTermineParHtml($slug));
            if (!empty($redirectionExist)) {
                $oldSlug = self::checkUrlTermineParHtml($slug); // slug original demandé
                $newSlug = self::checkUrlTermineParHtml($redirectionExist[0]->getNewUrl());

                // Vérifie si le newSlug existe déjà comme old_url (redirection inverse)
                $reverseRedirection = $this->redirectionsAutoRepository->findFailedRedirection($newSlug);
                if (!empty($reverseRedirection)) {
                    //  Supprimer la redirection inverse
                    $this->em->remove($reverseRedirection[0]);
                    $this->em->flush();
                }


                if ($newSlug && $newSlug !== '' && $newSlug !== $oldSlug) {
                    return $this->redirect($_ENV['SITE_URL'] . '/' . $newSlug . '.html/', 301);
                } else {
                    return $this->redirect($_ENV['SITE_URL'] . '/', 301);
                }
            }
            $scientificPageElements = $this->scientificPage->getScientificPageElements(str_replace('admin_', '', $slug));
            if (!$scientificPageElements) {
                //The URL does not contain '.html'
                if (!self::hasHtmlExtension($slug)) {
                    $slugParts = explode('/', $slug);
                    $slugParts = array_filter($slugParts, 'strlen'); // Removes empty elements
                    $lastPart = end($slugParts);
                    $hasPage = $this->pageRepository->findOneBy(['url' => $lastPart]);

                    return self::redirectToPage404();
                }

                $slugClean = self::clearUrl($slug);
                $slugPage = self::extractTextBetweenSlashAndHtml($slugClean);
                $pageExist = $this->pageRepository->findBy([
                    'url' => $slugPage,
                ]);
                if (count($pageExist) == 1) {
                    if ($pageExist[0]->isOnline() == false && !$userAuthenticated) {
                        return self::redirectToPage404();
                        exit();
                    }
                    $nouvelleSlug = $this->menuService->getSlugPage((int) $pageExist[0]->getParentId(), $pageExist[0]->getUrl());
                    //save inside redirection auto si url de page scientifique si non dans la table redirection
                    self::saveRedirectionAuto(self::checkUrlTermineParHtml($slug), $nouvelleSlug);
                    return $this->redirect($_ENV['SITE_URL'] . '/' . $nouvelleSlug . '.html/', 301);

                } elseif (count($pageExist) == 0) {
                    return self::redirectToPage404();
                } else {
                    // If you have multiple URLs
                    $segments = explode('/', explode('.html', $slugClean)[0]);
                    $filteredSegments = array_filter(
                        $segments,
                        function ($segment) {
                            return strlen($segment) > 1;
                        }
                    );
                    $filteredSegments = array_values($filteredSegments);
                    end($filteredSegments);
                    $pageWithSlug = $this->pageRepository->findBy(['url' => prev($filteredSegments)]);
                    if (
                        count($pageWithSlug) == 0
                    ) {
                        return self::redirectToPage404();
                    } elseif (count($pageWithSlug) == 1) {
                        if ($pageWithSlug[0]->isOnline() == false && !$userAuthenticated) {
                            return self::redirectToPage404();
                            exit();
                        }
                        $nouvelleSlug = $this->menuService->getSlugPage($pageWithSlug[0]->getId(), $slugPage);
                        self::saveRedirectionAuto(self::checkUrlTermineParHtml($slug), $nouvelleSlug);
                        return $this->redirect($_ENV['SITE_URL'] . '/' . $nouvelleSlug . '.html/', 301);

                    } else {
                        $infoPage = $this->homeService->getInfoHome();
                        return $this->render(
                            'Frontend/Pages/error404.html.twig',
                            [
                                'infoHomePage' => $infoPage,
                            ],
                            new Response('', Response::HTTP_NOT_FOUND)
                        );
                    }

                    $infoPage = $this->homeService->getInfoHome();
                    return $this->render(
                        'Frontend/Pages/error404.html.twig',
                        [
                            'infoHomePage' => $infoPage,
                        ],
                        new Response('', Response::HTTP_NOT_FOUND)
                    );
                }

                $infoPage = $this->homeService->getInfoHome();
                return $this->render(
                    'Frontend/Pages/error404.html.twig',
                    [
                        'infoHomePage' => $infoPage,
                    ],
                    new Response('', Response::HTTP_NOT_FOUND)
                );
            } else {
                return $this->render('Frontend/Pages/posts/index.html.twig', [
                    'scientificPage' => $scientificPageElements,
                    'route_edit_page' => $this->generaleController->getRouteEditBo($this->adminUrlGenerator, PageCrudController::class, $scientificPageElements['id'])
                ]);
            }
        } catch (Exception $e) {
            return self::redirectToPage404();
        }
    }

    private function extractTextBetweenSlashAndHtml($url)
    {
        $pattern = '/\/([^\/]+)\.html/';
        preg_match($pattern, $url, $matches);
        if (isset($matches[1])) {
            return $matches[1];
        } else {
            return false;
        }
    }

    private function clearUrl($slug)
    {
        //todo modif ou remove this
        $argumentsToRemove = ['/admin_5AIC/pages', '/admin_'];
        $url = preg_replace('/[0-9]/', '', str_replace($argumentsToRemove, '', $slug)); //todo change this
        $url_clean = preg_replace('#(?<!:)/+#', '/', $url); //$url
        //Todo remove this
        if (strpos($url_clean, '/voies-aeriennes/') !== false) {
            $urlToRedirect = self::verifySlugDoublons($url_clean, '/voies-aeriennes/voies-aeriennes/', '/voies-aeriennes/', '/appareil-respiratoire-orl/');
        } elseif (strpos($url_clean, '/medecines-alternatives/') !== false) {
            $urlToRedirect = self::verifySlugDoublons($url_clean, '/medecines-alternatives/medecines-alternatives/', '/medecines-alternatives/', '/m-decines-compl-mentaires/');
        } elseif (strpos($url_clean, '/cancer-orl/') !== false) {
            $urlToRedirect = self::verifySlug($url_clean, '/cancer-orl/', '/appareil-respiratoire-orl/');
        } elseif (strpos($url_clean, '/autres-cancers/') !== false) {
            $urlToRedirect = self::verifySlugDoublons($url_clean, '/autres-cancers/autres-cancers/', '/autres-cancers/', '/autres-types-de-cancers/');
        } elseif (strpos($url_clean, '/cancer/') !== false) {
            $urlToRedirect = self::verifySlug($url_clean, '/cancer/', '/le-cancer/');
        } elseif (strpos($url_clean, '/cancers-respiratoires/cancers-poumon/') !== false) {
            $urlToRedirect = self::verifySlug($url_clean, '/cancers-respiratoires/cancers-poumon/', '/appareil-respiratoire-orl/cancers-poumon/');
            /*         } elseif (strpos($url_clean, 'new/web/') !== false) {
            $urlToRedirect = self::verifySlug($url_clean, 'new/web/', ''); */
            /*       } elseif (strpos($url_clean, '/new') !== false) {
            $urlToRedirect = self::verifySlug($url_clean, 'new/', '/'); */
        } else {
            $urlToRedirect = $url_clean;
        }
        return $urlToRedirect;
    }


    private function redirectToPage404()
    {
        $infoPage = $this->homeService->getInfoHome();
        return $this->render(
            'Frontend/Pages/error404.html.twig',
            [
                'infoHomePage' => $infoPage,
            ],
            new Response('', Response::HTTP_NOT_FOUND)
        );
    }

    private function hasHtmlExtension($url)
    {
        return strpos($url, '.html') !== false;
    }

    private function verifySlugDoublons($slug, $search, $searchTwo, $replace)
    {
        if (strpos($slug, $search) !== false) {
            $texte = str_replace($search, $replace, $slug);
        } else if (strpos($slug, $searchTwo) !== false) {
            $texte = str_replace($searchTwo, $replace, $slug);
        }
        return $texte;
    }

    private function verifySlug($slug, $search, $replace)
    {
        if (strpos($slug, $search) !== false) {
            $texte = str_replace($search, $replace, $slug);
            return $texte;
        }
        return $slug;
    }

    private function saveRedirectionAuto($oldUrl, $newUrl)
    {
        $redirecctionAuto = new RedirectionAuto();
        $redirecctionAuto->setOldUrl($oldUrl);
        $redirecctionAuto->setNewUrl($newUrl);
        $redirecctionAuto->setCreatedAt(new DateTime('now'));
        $this->em->persist($redirecctionAuto);
        $this->em->flush();
        return true;
    }

    private function checkUrlTermineParHtml($url)
    {
        $path = $url;
        if (preg_match('/\.html\/?$/', $url)) {

            $path = preg_replace('/(\.html\/?)+$/', '', $url);
        }
        return $path;
    }

    public function removeAllAttributesTables($htmlContent)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $xpath = new DOMXPath($dom);

        //$tags = ['table', 'tbody', 'tr', 'th', 'td', 'ul', 'li', 'ol', 'span'];
        $tags = ['table'];

        foreach ($tags as $tag) {
            $elements = $xpath->query("//" . $tag);
            foreach ($elements as $element) {
                /*                 $element->removeAttribute('style');
                 */
                $element->removeAttribute('width');
                /*              $element->removeAttribute('cellpadding');
                $element->removeAttribute('cellspacing');
                $element->removeAttribute('class');
                $element->removeAttribute('border');
                $element->removeAttribute('valign'); */
            }
        }
        return $dom->saveHTML();
    }
}
