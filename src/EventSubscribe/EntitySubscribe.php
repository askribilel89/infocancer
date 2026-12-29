<?php

namespace App\EventSubscribe;

use DateTime;
use App\Entity\Cms;
use App\Entity\ContentGlossary;
use App\Entity\User;
use App\Entity\Page;
use App\Entity\Glossary;
use App\Entity\ParagraphesPage;
use App\Entity\MenuFooter;
use App\Entity\Redirection;
use App\Entity\RedirectionAuto;
use App\Services\MenuService;
use App\Helpers\CurrentUserHelper;
use App\Repository\HomeRepository;
use App\Entity\ResetPasswordRequest;
use App\Helpers\GeneratePdf as HelpersGeneratePdf;
use App\Repository\ContentGlossaryRepository;
use App\Repository\PageRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ParagraphesPageRepository;
use App\Repository\MenuFooterRepository;
use App\Repository\RedirectionRepository;
use App\Repository\RedirectionsAutoRepository;
use App\Repository\SettingsRepository;
use App\Services\GlobalService;
use Doctrine\ORM\Events;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityDeletedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use Symfony\Component\HttpFoundation\RedirectResponse;
use DOMDocument;
use DOMXPath;
use Exception;
use finfo;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class EntitySubscribe implements EventSubscriberInterface
{
    const PAGE_SIMPLE = 'simple';
    const PAGE_PORTAIL = 'portail';
    const PAGE_NOT_VISIBLE = 'non_visible';
    const MSG_CHECK_URL = 'Vérifier les URL';
    const EXIST_REDIRECTION = 'Il y a une redirection qui existe avec ce URL : ';
    const BAD_URL = 'Aucune page n\'existe avec cet URL : ';
    private $isUpdated;
    private $pattern;
    private $isUpdatedGlossaire;
    private $lastDateOfMAJ;
    private $htaccessPath;
    public function __construct(
        private EntityManagerInterface $em,
        private PageRepository $pageRepository,
        private ParagraphesPageRepository $paragraphesPageRepository,
        private HomeRepository $homeRepository,
        private MenuService $menuService,
        private RequestStack $requestStack,
        private CurrentUserHelper $currentUserHelper,
        private RedirectionsAutoRepository $redirectionsAutoRepository,
        private GlobalService $globalService,
        private HelpersGeneratePdf $generatePdf,
        private ParameterBagInterface $params,
        private ContentGlossaryRepository $contentGlossaryRepository,
        private MenuFooterRepository $menuFooterRepository,
        private SettingsRepository $settingsRepository,
        private RedirectionRepository $redirectionRepository,
        private HttpClientInterface $httpClient


    ) {
        $this->isUpdated = false;
        $this->isUpdatedGlossaire = false;
        $this->lastDateOfMAJ = "";
        if ($_ENV['APP_ENV'] == 'dev') {
            $this->pattern = '/infocancer-preprod\/(.*)/';
        } else {
            $this->pattern = '/infocancer\/(.*)/';
        }
        $this->htaccessPath = '.htaccess';
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => ['beforePersist', 1],
            BeforeEntityUpdatedEvent::class => ['beforeUpdate', 2],
            BeforeEntityDeletedEvent::class => ['RemovedForgetPasswordForUser', 4],
            AfterEntityPersistedEvent::class => ['handleAfterPersist', 5],
            AfterEntityUpdatedEvent::class => ['handleAfterUpdate', 6],
        ];
    }


    public function handleAfterPersist(AfterEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Page) {
            $nouvelleSlug = $this->menuService->getSlugPage((int) $entity->getParentId(), $entity->getUrl());
            $entity->setFirstSlug($nouvelleSlug);
            $this->em->persist($entity);
            $this->em->flush();
            /**
             * generate pdf file for each paragraphe has toDownload equal true
             */
            if (!empty($entity->getParagraphes())) {
                self::generatePdfFile($entity, $entity->getParagraphes(), $event);
            }
        }

        if ($entity instanceof Glossary) {
            if (!empty($entity->getContents())) {
                self::generatePdfFileGlossaire($entity, $entity->getContents(), $event);

                //Todo remove this or use
                /*     //optionnelle  generate all page
                self::generatePdfAllContentGlossaire($entity, $event); */
            }
        }
    }

    private function saveInHtaccessRedirect($ancienneUrl, $nouvelleUrl)
    {
        $badUrlExist = $this->redirectionRepository->redirectionExist($ancienneUrl);
        $correctUrlExist = $this->redirectionRepository->checkCorrectUrl($nouvelleUrl);
        if ($ancienneUrl == $nouvelleUrl) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if ($badUrlExist && $correctUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette redirection existe déjà.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if ($badUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Ancienne URL : "<b>' . $ancienneUrl . '</b>"  existe déjà.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }
        if ($correctUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Nouvelle URL : "<b>' . $nouvelleUrl . '</b>" existe déjà.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        self::readFileHtaccess('add', $ancienneUrl, $nouvelleUrl);
        self::cleanHtaccessFile();
    }

    private function readFileHtaccess($action, $ancienneUrl, $nouvelleUrl)
    {
        try {
            if (file_exists($this->htaccessPath)) {
                $htaccessContents = file_get_contents($this->htaccessPath);
                if ($action == 'add') {

                    self::addRedirect($ancienneUrl, $nouvelleUrl);
                }
            } else {
                throw new Exception('File not found');
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    private function cleanHtaccessFile()
    {
        if (file_exists($this->htaccessPath)) {
            $content = file_get_contents($this->htaccessPath);

            // Remove excess spaces between lines
            $content = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $content);

            // Save the cleaned content back to the file
            file_put_contents($this->htaccessPath, $content);

            return true; // Successfully cleaned the file
        } else {
            return false; // File not found
        }
    }

    private function addRedirect($ancienneUrl, $nouvelleUrl)
    {
        $redirection301 = new Redirection();
        $correctUrl = $nouvelleUrl;
        $pergMatchBadUrl = self::pregMatchUrl($ancienneUrl);
        $pergMatchCorrectUrl = self::pregMatchUrl($nouvelleUrl);


        if (!$pergMatchBadUrl || !$pergMatchCorrectUrl) {
            $warningMessageUrlField = 'Vérifier les deux URL.';
            if (!$pergMatchBadUrl) {
                $warningMessageUrlField = 'Vérifier l\'ancienne URL.';
            } elseif (!$pergMatchCorrectUrl) {
                $warningMessageUrlField = 'Vérifier la nouvelle URL.';
            }
            $this->requestStack->getSession()->getFlashBag()->add('warning', $warningMessageUrlField);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }
        $LineExist = self::doesLineExistInHtaccess("Redirect 301 " . $pergMatchBadUrl);
        if (!$LineExist) {
            $newHtaccessContent = "\nRedirect 301 " . $pergMatchBadUrl . " " . $correctUrl . "\n";
            file_put_contents($this->htaccessPath, $newHtaccessContent, FILE_APPEND | LOCK_EX);
            $this->requestStack->getSession()->getFlashBag()->add('success', 'La redirection a été enregistrée.');
            $redirection301->setSourceUrl($ancienneUrl);
            $redirection301->setDestinationUrl($nouvelleUrl);
            $redirection301->setCreatedAt(new DateTime());
            $this->em->persist($redirection301);
            $this->em->flush();
        }
    }

    private function pregMatchUrl($url)
    {
        $urlMatched = null;
        if (preg_match($this->pattern, $url, $matches)) {
            $urlMatched = $matches[0];
        } else {
            $urlMatched = null;
        }
        return $urlMatched;
    }

    private function doesLineExistInHtaccess($redirectFrom)
    {
        // Read the entire file into an array
        $lines = file($this->htaccessPath);
        // Check if the line exists in the file
        foreach ($lines as $line) {
            if (strpos($line, $redirectFrom) !== false) {
                return true;
            }
        }
        return false;
    }



    public function handleAfterUpdate(AfterEntityUpdatedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Page) {
            if ($this->isUpdated) {
                self::updateSlugPage($entity->getFirstSlug(), $entity->getSecondSlug(), $entity);
                $this->em->persist($entity);
                $this->em->flush();
                //save redirect Auto 
                $this->saveRedirection($entity->getFirstSlug(), $entity->getSecondSlug());
                //update children for pages if exist
                self::UpdateChildrenPages($entity);
                $patternUrl = $_ENV['SITE_URL'] . '/' . $entity->getFirstSlug();
                $newUrl = $_ENV['SITE_URL'] . '/' . $entity->getSecondSlug();
                $data = $this->paragraphesPageRepository->matchTexte($patternUrl);
                if (!empty($data)) {
                    self::replaceContentAndSave($data, $patternUrl . '.html/', $newUrl . '.html/');
                }
            }
            //generate pdf for each paragraphes 
            if (!empty($entity->getParagraphes())) {
                self::generatePdfFile($entity, $entity->getParagraphes(), $event);
            }
        }

        if ($entity instanceof Glossary) {
            if (!empty($entity->getContents())) {
                self::generatePdfFileGlossaire($entity, $entity->getContents(), $event);
            }
        }
    }


    public function beforePersist(BeforeEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();

        if ($entity instanceof MenuFooter) {
            $entity->setSettings($this->settingsRepository->find(1));
            if (null === $entity->getPosition()) {
                $entity->setPosition($this->menuFooterRepository->getNextPosition());
            }
            $error = $this->validateMenuFooterPages($entity);
            if (null !== $error) {
                $this->abortMenuFooterWithMessage($error);
            }
        }

        if ($entity instanceof RedirectionAuto) {
            $request = $this->requestStack->getCurrentRequest();
            // $queryOlduRL = $request->query->get('oldUrl');

            $badUrlWithHttp = $entity->getOldUrl();
            $betterUrlWithHttp = $entity->getNewUrl();
            $inputOldUrl = $entity->getOldUrl();
            /**
             * Clean the urls , remove last .html 
             * Check the url exit or non , check old url exist 
             */
            $valueNewUrl = '';
            //check if the urls identiques
            if ($entity->getOldUrl() == $entity->getNewUrl()) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }

            $oldUrl = self::removeExtentionHTML($entity->getOldUrl()); // return string between /infocancer/ and .html/
            $newUrl = self::removeExtentionHTML($entity->getNewUrl());

            if (!$oldUrl || !$newUrl) {
                //affche message alert verifier les url 
                $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::MSG_CHECK_URL);
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            } else {
                $oldUrlHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                    'oldUrl' => $oldUrl
                ]);
                if ($oldUrlHasRedirect) {
                    $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::EXIST_REDIRECTION . $_ENV['SITE_URL'] . '/' . $oldUrl . '.html/');
                    $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                    $response->send();
                    exit;
                } else {
                    $newUrlExistHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                        'oldUrl' => $newUrl
                    ]);
                    //chck if l'url nouvelle url has a page 
                    $bonUrl = $this->pageRepository->createQueryBuilder('m')
                        ->where('m.secondSlug = :slug OR m.firstSlug = :slug')
                        ->setParameter('slug', $newUrl)
                        ->getQuery()
                        ->getOneOrNullResult();

                    if (!$bonUrl) {
                        $this->requestStack->getSession()->getFlashBag()->add(
                            'warning',
                            EntitySubscribe::BAD_URL . $_ENV['SITE_URL'] . '/' . $newUrl . '.html/'
                        );
                        $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                        $response->send();
                        exit;
                    }

                    if ($newUrlExistHasRedirect) {
                        //get value to redirect
                        $valueNewUrl = $newUrlExistHasRedirect->getNewUrl();
                    } else {
                        $valueNewUrl = $newUrl;
                    }
                    //before persist update all redirections, if old Url is value in nwUrl
                    $redirectionToUpdate = $this->redirectionsAutoRepository->findBy([
                        'newUrl' => $oldUrl
                    ]);
                    if (!empty($redirectionToUpdate)) {
                        foreach ($redirectionToUpdate as $redirect) {
                            //update
                            $redirect->setNewUrl($valueNewUrl);
                            $redirect->setUpdatedAt(new DateTime());
                            $this->em->persist($redirect);
                            $this->em->flush();
                        }
                    }
                    // persist data 
                    $entity->setOldUrl($oldUrl);
                    $entity->setNewUrl($valueNewUrl);
                    $entity->setCreatedAt(new DateTime('now'));
                    $entity->setAddedFrom('formulaire');
                    $this->em->persist($entity);
                    $this->em->flush();

                    /*    if ($queryOlduRL) {
                        //save in htaccess 
                        self::saveInHtaccessRedirect($badUrlWithHttp, $betterUrlWithHttp);
                    }
 */



                }
            }
        }

        if ($entity instanceof Cms || $entity instanceof Glossary) {
            $dateAction = new DateTime();
            $entity->setCreatedAt($dateAction);
            $entity->setUpdatedAt($dateAction);
        }

        if ($entity instanceof Page) {
            //setIsHelp
            $request = $this->requestStack->getCurrentRequest();
            $currentUser = $this->currentUserHelper->getCurrentUser();

            /** set type page by property paragraphes
             * if count paragraphes equals 0 , type is portail else type is page simple
             */
            if ($entity->getParentId() != null) {
                self::setTypePages($entity);
                self::setLevelMenu($entity);
                self::setOrderMenuOnAction($entity);
            } else {
                $entity->setParentId(0);
                $entity->setLevel(1);
            }


            $dateAction = new DateTime();
            //seT LAST DATE UPDATE
            $entity->setCreatedAt($dateAction);
            $entity->setUpdatedAT($dateAction);
            $entity->setActionBy($currentUser);
            // self::setLastDateUpdate($entity->getCreatedAt());
            if (count($entity->getParagraphes()) > 0 and $entity->isOnline() == 1 and $entity->getParentId() != null) {
                $entity->setLastModif($dateAction); //page simple
                self::setLastDateUpdate($entity);
            }
        }
    }

    public function beforeUpdate(BeforeEntityUpdatedEvent $event)
    {
        $entity = $event->getEntityInstance();
        $currentUser = $this->currentUserHelper->getCurrentUser();

        if ($entity instanceof MenuFooter) {
            $error = $this->validateMenuFooterPages($entity, $entity->getId());
            if (null !== $error) {
                $this->abortMenuFooterWithMessage($error);
            }
        }

        if ($entity instanceof RedirectionAuto) {
            //get Origin data in data base 
            $unitOfWork = $this->em->getUnitOfWork();
            $originalEntityData = $unitOfWork->getOriginalEntityData($entity);

            if ($entity->getOldUrl() == $entity->getNewUrl()) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }

            if ($originalEntityData['oldUrl'] === $entity->getOldUrl() && $originalEntityData['newUrl'] === $entity->getNewUrl()) {
                $this->requestStack->getSession()->getFlashBag()->add('success', 'Aucune modification enregistrée.');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            } elseif ($originalEntityData['oldUrl'] !== $entity->getOldUrl() && $originalEntityData['newUrl'] === $entity->getNewUrl()) {
                self::updateRedictionAutoIfOldUrlChanged($entity);
            } elseif ($originalEntityData['oldUrl'] === $entity->getOldUrl() && $originalEntityData['newUrl'] !== $entity->getNewUrl()) {
                self::updateRedictionAutoIfNewUrlChanged($entity);
            } else {
                self::updateRedictionAuto($entity);
            }
        }

        if ($entity instanceof Glossary) {
            $unitOfWork = $this->em->getUnitOfWork();
            $originalEntityData = $unitOfWork->getOriginalEntityData($entity);
            if ($originalEntityData['libelle'] !== $entity->getLibelle() || $originalEntityData['url'] !== $entity->getUrl()) {
                $this->isUpdatedGlossaire = true;
            }
        }

        if ($entity instanceof Cms || $entity instanceof Glossary) {
            $entity->setUpdatedAt(new DateTime());
        }


        //update levelof menu
        if ($entity instanceof Page) {
            // À chaque modification de la page dans le BO,
            // on vide le résumé pour qu'il soit régénéré côté front,
            // sauf si l'admin a choisi de le conserver.
            if (!$entity->isPreserveSummary()) {
                $entity->setSummary(null);
            }

            $unitOfWork = $this->em->getUnitOfWork();
            $originalEntityData = $unitOfWork->getOriginalEntityData($entity);
            if ($originalEntityData['parentId'] !== $entity->getParentId() || $originalEntityData['url'] !== $entity->getUrl()) {
                $this->isUpdated = true;
            }
            //$this->oldParagraphes  = $originalEntityData['paragraphes'];
            /** set type page by property paragraphes
             * if count paragraphes equals 0 , type is portail else type is page simple
             */
            if ($entity->getParentId() != null) {
                self::setTypePages($entity);
                self::setLevelMenu($entity);
            } else {
                $entity->setParentId(0);
                $entity->setLevel(1);
            }
            $dateAction = new DateTime();
            //seT LAST DATE UPDATE
            $entity->setUpdatedAT($dateAction);
            $entity->setActionBy($currentUser); //add user update
            if (count($entity->getParagraphes()) > 0 and $entity->isOnline() == 1 and $entity->getParentId() != null) {
                $entity->setLastModif($dateAction);
                self::setLastDateUpdate($entity);
                $entity->setActionBy($currentUser);
            }
        }
    }

    public function RemovedForgetPasswordForUser(BeforeEntityDeletedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if (!$entity instanceof User) {
            return;
        }
        $idUser = $entity->getId();
        $userWithRelation = $this->em->getRepository(ResetPasswordRequest::class)->findBy(array('user' => $idUser));
        if ($userWithRelation) {
            foreach ($userWithRelation as $u) {
                $this->em->remove($u);
            }
        }
        $this->em->flush();
    }

    private function setLevelMenu(Page $menus)
    {
        $parent = $this->em->getRepository(Page::class)->findBy(array('id' => $menus->getParentId()));
        if ($parent) {
            $levelParent = $parent[0]->getLevel();
            $menus->setLevel($levelParent + 1);
        } else {
            $menus->setLevel(1);
        }
    }

    private function setTypePages(Page $menus)
    {
        $countParagraphes = count($menus->getParagraphes());

        if ($countParagraphes != 0) {
            $menus->setPageType(self::PAGE_SIMPLE);
        } else {
            if ($menus->getParentId() == '0') {
                $menus->setPageType(self::PAGE_NOT_VISIBLE);
            } else {
                $menus->setPageType(self::PAGE_PORTAIL);
            }
        }
    }

    private function setLastDateUpdate(Page $entity)
    {
        $home = $this->homeRepository->find(1);
        if (!$home) {
            return;
        }
        $home->setLastYearUpdateNews(new DateTime());
    }

    /*verif if exist menu then get last order , else set order 0 */
    private function setOrderMenuOnAction(Page $menu)
    {
        $lastOrder = $this->pageRepository->findLastOrderMenuByLevel($menu->getLevel());
        if ($lastOrder === null) {
            $menu->setOrdre(0);
        } else {
            $menu->setOrdre($lastOrder + 1);
        }
    }

    private function updateSlugPage($firstSlug, $seconSlug, Page $menu)
    {
        $nouvelleSlug = $this->menuService->getSlugPage((int) $menu->getParentId(), $menu->getUrl());
        if ($seconSlug) {
            $oldSlug = $firstSlug;
            $menu->setFirstSlug($seconSlug);
        }
        $menu->setSecondSlug($nouvelleSlug);

        return true;
    }

    private function saveRedirection($firstUrl, $secondUrl)
    {
        //check if exist redirection avec oldUrl = secondUrl , then remove this 
        $redirectionExist = $this->redirectionsAutoRepository->findBy([
            'oldUrl' => $secondUrl
        ]);

        if (!empty($redirectionExist)) {
            foreach ($redirectionExist as $redirect) {
                $this->em->remove($redirect);
                $this->em->flush();
            }
        }
        //befoe sabe the redirection , check if exist redirection whith secondUrl equal firstUrl and replace 

        $existRedirection = $this->redirectionsAutoRepository->findRedirection($firstUrl);
        if ($existRedirection) {
            foreach ($existRedirection as $red) {
                $red->setNewUrl($secondUrl);
                $this->em->persist($red);
            }
        }
        $redirection = new RedirectionAuto();
        $redirection->setOldUrl($firstUrl);
        $redirection->setNewUrl($secondUrl);
        $redirection->setUpdatedAt(new DateTime('now'));
        $this->em->persist($redirection);
        $this->em->flush();
    }

    private function saveRedirectionChildren($firstUrl, $secondUrl)
    {
        //check if exist redirection avec oldUrl = secondUrl , then remove this 
        $redirectionExist = $this->redirectionsAutoRepository->findBy([
            'oldUrl' => $secondUrl
        ]);

        if (!empty($redirectionExist)) {
            foreach ($redirectionExist as $redirect) {
                $this->em->remove($redirect);
                $this->em->flush();
            }
        }

        $redirectionExist2 = $this->redirectionsAutoRepository->findBy([
            'newUrl' => $secondUrl
        ]);

        if (!empty($redirectionExist2)) {
            foreach ($redirectionExist2 as $redirect) {
                $this->em->remove($redirect);
                $this->em->flush();
            }
        }



        //befoe sabe the redirection , check if exist redirection whith secondUrl equal firstUrl and replace 

        $existRedirection = $this->redirectionsAutoRepository->findRedirection($firstUrl);
        if ($existRedirection) {
            foreach ($existRedirection as $red) {
                $red->setNewUrl($secondUrl);
                $this->em->persist($red);
            }
        }
        $redirection = new RedirectionAuto();
        $redirection->setOldUrl($firstUrl);
        $redirection->setNewUrl($secondUrl);
        $redirection->setUpdatedAt(new DateTime('now'));
        $this->em->persist($redirection);
        $this->em->flush();
    }

    private function replaceContentAndSave($data, $patternUrl, $newUrl)
    {
        foreach ($data as $parg) {
            $monTexte = $parg['text'];
            $newTexte = str_replace($patternUrl, $newUrl, $monTexte);
            $newparg = $this->paragraphesPageRepository->find((int) $parg['id']);
            $newparg->setText($newTexte);
            $this->em->persist($newparg);
            $this->em->flush();
        }
    }

    /**
     * Update the children pages for the page to edited
     */
      private function UpdateChildrenPages($entity)
    {
        if (!$entity->getParentId() || $entity->getParentId() == 0) {
            $ParantPageEdit = $entity;
        } else {
            $ParantPageEdit = $this->pageRepository->find((int) $entity->getParentId());
        }
        if ($ParantPageEdit->getSecondSlug()) {
            $slugParantPageEdit = $ParantPageEdit->getSecondSlug();
        } else {
            $slugParantPageEdit = $ParantPageEdit->getFirstSlug();
        }

        $menusParentAndChildren = $this->globalService->getchildrenToPageEdite($entity->getId());

        foreach ($menusParentAndChildren as $childrenToPageEdit) {

            $page = $this->pageRepository->find($childrenToPageEdit['id']);
            if ($page->getSecondSlug()) {
                $page->setFirstSlug($page->getSecondSlug());
                $page->setSecondSlug($slugParantPageEdit . '/' . $entity->getUrl() . $childrenToPageEdit['slug']);
            } else {
                $page->setSecondSlug($slugParantPageEdit . '/' . $entity->getUrl() . $childrenToPageEdit['slug']);
            }
            $page->setLevel($entity->getLevel() + 1);
            $this->em->persist($page);
            $this->em->flush();

            //save inside table redirectionauto 
            $this->saveRedirection($page->getFirstSlug(), $slugParantPageEdit . '/' . $entity->getUrl() . $childrenToPageEdit['slug']);

            if ($childrenToPageEdit['has_children']) {
                foreach ($childrenToPageEdit['children'] as $children) {
                    $pagecHIL = $this->pageRepository->find($children['id']);
                    if ($pagecHIL->getSecondSlug()) {
                        $pagecHIL->setFirstSlug($pagecHIL->getSecondSlug());
                    } else {
                        $pagecHIL->setSecondSlug($slugParantPageEdit . '/' . $entity->getUrl() . $children['slug']);
                    }
                    $parentPag = $this->pageRepository->find((int) $children['parentId']);
                    $pagecHIL->setLevel($parentPag->getLevel() + 1);
                    $this->em->persist($pagecHIL);
                    $this->em->flush();
                    //save inside table redirectionauto 
                    $this->saveRedirection($pagecHIL->getFirstSlug(), $slugParantPageEdit . '/' . $entity->getUrl() . $children['slug']);
                    self::decorateChildren($entity, $children, $this->pageRepository, $slugParantPageEdit);
                }
            }
        }
    }

    private function decorateChildren($entity, $array, $pageRepository, $slugParantPageEdit)
    {
        if ($array['has_children']) {
            foreach ($array['children'] as $children) {
                $pageOTHER = $pageRepository->find($children['id']);
                $pageOTHER->setSecondSlug($slugParantPageEdit . '/' . $entity->getUrl() . $children['slug']);
                $this->em->persist($pageOTHER);
                $parentPag = $this->pageRepository->find((int) $children['parentId']);
                $pageOTHER->setLevel($parentPag->getLevel() + 1);
                $this->em->flush();

                //save inside table redirectionauto 
                $this->saveRedirection($pageOTHER->getFirstSlug(), $slugParantPageEdit . '/' . $entity->getUrl() . $children['slug']);
            }
        }
    }

    public function removeExtentionHTML($url)
    {
        /*      $path = $url;
        if (preg_match('/\.html\/?$/', $url)) {

            $path = preg_replace('/(\.html\/?)+$/', '', $url);
        }
        return $path; */

        if (preg_match($this->pattern, $url, $matches)) {
            // $matches[1] contient la partie capturée de l'URL après "infocancer/"
            $path = $matches[1];

            // Supprimer le slash final si présent
            $path = rtrim($path, '/');

            // Supprimer ".html" à la fin si présent
            $path = preg_replace('/\.html\/?$/', '', $path);

            $res = $path; // Affiche: en-savoir-plus/le-cancer/la-nomenclature-des-tumeurs
        } else {
            $res = null;
        }
        return $res;
    }

    private function updateRedictionAuto($entity)
    {
        $valueNewUrl = '';
        $oldUrl = self::removeExtentionHTML($entity->getOldUrl());
        $newUrl = self::removeExtentionHTML($entity->getNewUrl());
        if (!$oldUrl || !$newUrl) {
            //affche message alert verifier les url 
            $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::MSG_CHECK_URL);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        } else {
            $oldUrlHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                'oldUrl' => $oldUrl
            ]);
            if ($oldUrlHasRedirect) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::EXIST_REDIRECTION . $_ENV['SITE_URL'] . '/' . $oldUrl . '.html/');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            } else {
                $newUrlExistHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                    'oldUrl' => $newUrl
                ]);
                //chck if l'url exist in Menus
                $bonUrl = $this->pageRepository->createQueryBuilder('m')
                    ->where('m.secondSlug = :slug OR m.firstSlug = :slug')
                    ->setParameter('slug', $newUrl)
                    ->getQuery()
                    ->getOneOrNullResult();

                if (!$bonUrl) {
                    $this->requestStack->getSession()->getFlashBag()->add(
                        'warning',
                        EntitySubscribe::BAD_URL . $_ENV['SITE_URL'] . '/' . $newUrl . '.html/'
                    );
                    $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                    $response->send();
                    exit;
                }


                if ($newUrlExistHasRedirect) {
                    //get value to redirect
                    $valueNewUrl = $newUrlExistHasRedirect->getNewUrl();
                } else {
                    $valueNewUrl = $newUrl;
                }
                //before persist update all redirections, if old Url is value in nwUrl
                $redirectionToUpdate = $this->redirectionsAutoRepository->findBy([
                    'newUrl' => $oldUrl
                ]);
                if (!empty($redirectionToUpdate)) {
                    foreach ($redirectionToUpdate as $redirect) {
                        //update
                        $redirect->setNewUrl($valueNewUrl);
                        $redirect->setUpdatedAt(new DateTime());
                        $this->em->persist($redirect);
                        $this->em->flush();
                    }
                }
                // persist data 
                $entity->setOldUrl($oldUrl);
                $entity->setNewUrl($valueNewUrl);
                $entity->setLastDateUpdate(new DateTime('now'));
                $entity->setAddedFrom('formulaire');
                $this->em->persist($entity);
                $this->em->flush();
            }
        }
    }

    private function updateRedictionAutoIfOldUrlChanged($entity)
    {
        $valueNewUrl = '';
        $oldUrl = self::removeExtentionHTML($entity->getOldUrl());
        $newUrl = self::removeExtentionHTML($entity->getNewUrl());
        if (!$oldUrl || !$newUrl) {
            //affche message alert verifier les url 
            $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::MSG_CHECK_URL);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        } else {
            $oldUrlHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                'oldUrl' => $oldUrl
            ]);
            if ($oldUrlHasRedirect) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::EXIST_REDIRECTION . $_ENV['SITE_URL'] . '/' . $oldUrl . '.html/');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            } else {
                $valueNewUrl = $newUrl;
                //before persist update all redirections, if old Url is value in nwUrl
                $redirectionToUpdate = $this->redirectionsAutoRepository->findBy([
                    'newUrl' => $oldUrl
                ]);
                if (!empty($redirectionToUpdate)) {
                    foreach ($redirectionToUpdate as $redirect) {
                        //update
                        $redirect->setNewUrl($valueNewUrl);
                        $redirect->setUpdatedAt(new DateTime());
                        $this->em->persist($redirect);
                        $this->em->flush();
                    }
                }
                // persist data 
                $entity->setOldUrl($oldUrl);
                $entity->setNewUrl($valueNewUrl);
                $entity->setLastDateUpdate(new DateTime('now'));
                $entity->setAddedFrom('formulaire');
                $this->em->persist($entity);
                $this->em->flush();
            }
        }
    }

    private function updateRedictionAutoIfNewUrlChanged($entity)
    {
        $valueNewUrl = '';
        $oldUrl = self::removeExtentionHTML($entity->getOldUrl());
        $newUrl = self::removeExtentionHTML($entity->getNewUrl());
        if (!$oldUrl || !$newUrl) {
            //affche message alert verifier les url 
            $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::MSG_CHECK_URL);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        } else {


            $newUrlExistHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                'oldUrl' => $newUrl
            ]);
            //chck if l'url exist in Menus
            $bonUrl = $this->pageRepository->createQueryBuilder('m')
                ->where('m.secondSlug = :slug OR m.firstSlug = :slug')
                ->setParameter('slug', $newUrl)
                ->getQuery()
                ->getOneOrNullResult();

            if (!$bonUrl) {
                $this->requestStack->getSession()->getFlashBag()->add(
                    'warning',
                    EntitySubscribe::BAD_URL . $_ENV['SITE_URL'] . '/' . $newUrl . '.html/'
                );
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }

            if ($newUrlExistHasRedirect) {
                //get value to redirect
                $valueNewUrl = $newUrlExistHasRedirect->getNewUrl();
            } else {
                $valueNewUrl = $newUrl;
            }
            //before persist update all redirections, if old Url is value in nwUrl
            $redirectionToUpdate = $this->redirectionsAutoRepository->findBy([
                'newUrl' => $oldUrl
            ]);
            if (!empty($redirectionToUpdate)) {
                foreach ($redirectionToUpdate as $redirect) {
                    //update
                    $redirect->setNewUrl($valueNewUrl);
                    $redirect->setUpdatedAt(new DateTime());
                    $this->em->persist($redirect);
                    $this->em->flush();
                }
            }
            // persist data 
            $entity->setOldUrl($oldUrl);
            $entity->setNewUrl($valueNewUrl);
            $entity->setLastDateUpdate(new DateTime('now'));
            $entity->setAddedFrom('formulaire');
            $this->em->persist($entity);
            $this->em->flush();
        }
    }

    public function generatePdfFile(Page $entity, $paragraphes, $event)
    {
        $last_DateOfMAJ = "";
        $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::LONG, \IntlDateFormatter::NONE);
        $this->lastDateOfMAJ = $entity->getUpdatedAT()
            ? 'Révision ' . $formatter->format($entity->getUpdatedAT())
            : $formatter->format($entity->getCreatedAt());
        foreach ($paragraphes as $index => $p) {

            if ($p->isToDownload()) {
                if ($event instanceof AfterEntityUpdatedEvent) {
                    if (is_null($p->getFile())) {
                        self::handleGeneratePdf($entity, $p);
                    } else {
                        //  if ($this->isUpdated) {
                        self::removeFile($p);
                        self::handleGeneratePdf($entity, $p);
                        /*   } else {
                            continue;
                        } */
                        continue;
                    }
                } else {
                    self::handleGeneratePdf($entity, $p);
                }
            }
        }
    }



    public function generatePdfFileGlossaire(Glossary $entity, $paragraphes, $event)
    {
        $last_DateOfMAJ = "";
        $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::LONG, \IntlDateFormatter::NONE);
        $this->lastDateOfMAJ = $entity->getUpdatedAT()
            ? 'Révision ' . $formatter->format($entity->getUpdatedAT())
            : $formatter->format($entity->getCreatedAt());
        foreach ($paragraphes as $index => $p) {
            if ($p->isToDownload()) {
                if ($event instanceof AfterEntityUpdatedEvent) {
                    if (is_null($p->getFile())) {
                        self::handleGeneratePdfGlossaire($entity, $p);
                    } else {
                        //     if ($this->isUpdated) {
                        self::removeFileGlossaire($p);
                        self::handleGeneratePdfGlossaire($entity, $p);
                        /*    } else {
                            continue;
                        } */
                        continue;
                    }
                } else {
                    self::handleGeneratePdfGlossaire($entity, $p);
                }
            }
        }
    }

    public function generatePdfAllContentGlossaire(Glossary $entity, $event)
    {
        $data['images'] = [];
        $data['lastParag'] = '';
        $data['imageLogo']['mimeType'] = $this->generatePdf->getMimeTymeImageFromPath($_ENV['PATH_LOGO']);
        $data['imageLogo']['base64Image'] = base64_encode(file_get_contents($_ENV['PATH_LOGO']));
        $data['titlePage'] = 'Glossaire - ' . mb_strtoupper($entity->getLibelle());
        $data['urlPage'] = 'Glossaire - ' . mb_strtoupper($entity->getLibelle());
    
        $formatter = new \IntlDateFormatter('fr_FR', \IntlDateFormatter::LONG, \IntlDateFormatter::NONE);
         $data['lastParag'] = $entity->getUpdatedAt()
            ? 'Révision ' . $formatter->format($entity->getUpdatedAt())
            : $formatter->format($entity->getCreatedAt());



        $data['sourcePage'] = $_ENV['SITE_URL'] . '/glossaire/' . $entity->getLibelle() . '.html/';
        $fileName = $this->generatePdf->generateGlossaireToPdf($_ENV['MODEL_PDF_Gloss_all'], $data, $entity);

        $this->em->persist($entity);
        $this->em->flush();
    }


    private function handleGeneratePdfGlossaire($entity, ContentGlossary $p)
    {
        $data = [];
        $data['images'] = [];
        $data['imageLogo']['mimeType'] = $this->generatePdf->getMimeTymeImageFromPath($_ENV['PATH_LOGO']);
        $data['imageLogo']['base64Image'] = base64_encode(file_get_contents($_ENV['PATH_LOGO']));
        $data['titlePage'] = 'Glossaire - ' . mb_strtoupper($p->getCms()->getLibelle());
        $data['urlPage'] = 'Glossaire - ' . mb_strtoupper($p->getCms()->getLibelle());
        $data['idParag'] = $p->getId();
        $data['titleParag'] = $p->getTitle();
        $glossaryId = $p->getCms()->getId();
        //$lastParg = $this->contentGlossaryRepository->findOneBy(['glossaries' => $glossaryId, 'title' => 'mise à jour'], ['ordre' => "desc"]);
        $data['lastParag'] = $this->lastDateOfMAJ;
        //  $data['lastParag'] = $lastParg ? self::getDateMiseAjour($lastParg->getText()) : '';
        $data['contenu'] = str_replace('text-align: justify;', 'text-align: left;', $p->getText());
        $data['sourcePage'] = $_ENV['SITE_URL'] . '/glossaire/' . $p->getCms()->getLibelle() . '.html/';
        $fileName = $this->generatePdf->createPdfFromTemplate($_ENV['MODEL_PDF'], $data, $entity);
        $p->setFile($fileName);
        $this->em->persist($p);
        $this->em->flush();
    }

    private function handleGeneratePdf($entity, ParagraphesPage $p)
    {
        $data = [];
        $data['images'] = [];
        $data['imageLogo']['mimeType'] = $this->generatePdf->getMimeTymeImageFromPath($_ENV['PATH_LOGO']);
        $data['imageLogo']['base64Image'] = $this->generatePdf->getImageAsBase64($_ENV['PATH_LOGO']);
        $data['titlePage'] = $p->getMenu()->getLibelle();
        $data['urlPage'] = $p->getMenu()->getUrl();
        $data['idParag'] = $p->getId();
        $data['titleParag'] = $p->getTitle();
        //$lastParg =  $this->paragraphesPageRepository->findOneBy(['menu' => $p->getMenu()->getId(), 'titre' => 'mise à jour'], ['ordre' => 'DESC']);
        $data['lastParag'] = $this->lastDateOfMAJ;
        //  $data['lastParag'] = $lastParg ? self::getDateMiseAjour($lastParg->getText()) : '';
        $contenuWithBase64 = self::findImgAndConvertToBase64($p->getText());
        $data['contenu'] = str_replace('text-align: justify;', 'text-align: left;', $contenuWithBase64);
        if ($entity->getSecondSlug()) {
            $data['sourcePage'] = $_ENV['SITE_URL'] . '/' . $entity->getSecondSlug() . '.html/';
        } else {
            $data['sourcePage'] = $_ENV['SITE_URL'] . '/' . $entity->getFirstSlug() . '.html/';
        }

        if ($p->getStyle()) {
            foreach ($p->getImages() as $key => $img) {
                $imageUrl = $img->getImagePopUp();
                if (!$imageUrl) {
                    $imageUrl = $img->getImageMedia();
                }

                if ($imageUrl) {
                    $data['images'][$key]['mimeType'] = $this->generatePdf->getMimeTymeImageFromPath($imageUrl);
                    $data['images'][$key]['base64Image'] = $this->generatePdf->getImageAsBase64($imageUrl);
                }
            }
        }

        //call the function download and generate pdf file 
        $fileName = $this->generatePdf->createPdfFromTemplate($_ENV['MODEL_PDF'], $data, $entity);
        $p->setFile($fileName);
        $this->em->persist($p);
        $this->em->flush();
    }

    private function removeFile($p)
    {
        $filePath = __DIR__ . '/../../public/uploads/pdf/' . $p->getFile();
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    private function removeFileGlossaire($p)
    {
        $filePath = __DIR__ . '/../../public/uploads/pdf/glossaire/' . $p->getFile();
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    private function removeAllCssfromTexte($htmlContent)
    {

        // Créez une instance de DOMDocument
        $dom = new DOMDocument();
        // Chargez votre HTML dans l'instance de DOMDocument
        @$dom->loadHTML($htmlContent, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        // Utilisez DOMXPath pour trouver tous les éléments ayant un attribut 'style'
        $xpath = new DOMXPath($dom);
        $nodes = $xpath->query('//*[@style]');
        // Parcourez tous les éléments trouvés et supprimez l'attribut 'style'
        foreach ($nodes as $node) {
            $node->removeAttribute('style');
        }
        // Sauvegardez le HTML sans les attributs de style
        $htmlWithoutStyles = $dom->saveHTML();
        // Affichez le résultat
        return $htmlWithoutStyles;
    }

    private function findImgAndConvertToBase64($text)
    {
        // Expression régulière pour trouver les sources d'images
        preg_match_all('/<img.*?src="(.*?)"/', $text, $matches);

        $imagesUrls = $matches[1];

        foreach ($matches[1] as $imageUrl) {
            $completeImageUrl = $imageUrl;
            // Téléchargez l'image
            $imageData = file_get_contents($completeImageUrl);
            if ($imageData === false) {
                continue; // Si l'image ne peut pas être téléchargée, passez à la suivante
            }
            // Obtenez le type MIME de l'image
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($imageData);

            // Convertissez l'image en base64
            $base64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);

            // Remplacez le lien de l'image par la version base64 dans le texte
            $text = str_replace($imageUrl, $base64, $text);
        }

        return $text;
    }

    private function getDateMiseAjour($htmlString)
    {

        // HTML content with special entities

        // Create a new DOMDocument instance
        $dom = new DOMDocument();

        // Use libxml_use_internal_errors to suppress warnings from malformed HTML
        libxml_use_internal_errors(true);

        // Load the HTML content
        @$dom->loadHTML($htmlString, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        // Clear the libxml error buffer
        libxml_clear_errors();

        // Restore error handling behavior
        libxml_use_internal_errors(false);

        // Look for the <p> tag
        $paragraphs = $dom->getElementsByTagName('p');

        // Assuming there's at least one <p> tag, get the content of the first one
        if ($paragraphs->length > 0) {
            $pContent = $paragraphs->item(0)->nodeValue;

            // Output the content of the <p> tag
            return $pContent; // Outputs: 24 décembre 2023
        } else {
            return "";
        }
    }

    public function saveInRedirectionAuto(Redirection $entity)
    {

        $badUrlWithHttp = $entity->getSourceUrl();
        $betterUrlWithHttp = $entity->getDestinationUrl();
        $inputOldUrl = $entity->getSourceUrl();
        /**
         * Clean the urls , remove last .html 
         * Check the url exit or non , check old url exist 
         */
        $valueNewUrl = '';

        //check if the urls identiques
        if ($entity->getSourceUrl() == $entity->getDestinationUrl()) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        $oldUrl = self::removeExtentionHTML($entity->getSourceUrl()); // return string between /infocancer/ and .html/
        $newUrl = self::removeExtentionHTML($entity->getDestinationUrl());

        if (!$oldUrl || !$newUrl) {
            //affche message alert verifier les url 
            $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::MSG_CHECK_URL);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        } else {
            $oldUrlHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                'oldUrl' => $oldUrl
            ]);
            if ($oldUrlHasRedirect) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', EntitySubscribe::EXIST_REDIRECTION . $_ENV['SITE_URL'] . '/' . $oldUrl . '.html/');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            } else {
                $newUrlExistHasRedirect = $this->redirectionsAutoRepository->findOneBy([
                    'oldUrl' => $newUrl
                ]);
                //chck if l'url nouvelle url has a page 
                $bonUrl = $this->pageRepository->createQueryBuilder('m')
                    ->where('m.secondSlug = :slug OR m.firstSlug = :slug')
                    ->setParameter('slug', $newUrl)
                    ->getQuery()
                    ->getOneOrNullResult();

                if (!$bonUrl) {
                    $this->requestStack->getSession()->getFlashBag()->add(
                        'warning',
                        EntitySubscribe::BAD_URL . $_ENV['SITE_URL'] . '/' . $newUrl . '.html/'
                    );
                    $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                    $response->send();
                    exit;
                }


                if ($newUrlExistHasRedirect) {
                    //get value to redirect
                    $valueNewUrl = $newUrlExistHasRedirect->getNewUrl();
                } else {
                    $valueNewUrl = $newUrl;
                }
                //before persist update all redirections, if old Url is value in nwUrl
                $redirectionToUpdate = $this->redirectionsAutoRepository->findBy([
                    'newUrl' => $oldUrl
                ]);
                if (!empty($redirectionToUpdate)) {
                    foreach ($redirectionToUpdate as $redirect) {
                        //update
                        $redirect->setNewUrl($valueNewUrl);
                        $redirect->setUpdatedAt(new DateTime());
                        $this->em->persist($redirect);
                        $this->em->flush();
                    }
                }
                // persist data redirection auto
                $redirectionAuto = new RedirectionAuto();

                $redirectionAuto->setOldUrl($oldUrl);
                $redirectionAuto->setNewUrl($valueNewUrl);
                $redirectionAuto->setCreatedAt(new DateTime('now'));
                $redirectionAuto->setAddedFrom('formulaire');
                $this->em->persist($redirectionAuto);
                $this->em->flush();


            }
        }
    }

    private function validateMenuFooterPages(MenuFooter $entity, ?int $excludeMenuFooterId = null): ?string
    {
        $page = $entity->getPage();
        if (!$page) {
            return 'Veuillez sélectionner une page.';
        }

        $pageId = $page->getId();

        if ($this->menuFooterRepository->isPageUsedAsMenuFooterPage($pageId, $excludeMenuFooterId)) {
            return 'Cette page est déjà utilisée comme menu footer : <b>' . $page->getLibelle() . '</b>';
        }

        if ($this->menuFooterRepository->isPageUsedAsSubPageFooter($pageId)) {
            return 'Cette page est déjà utilisée comme sous-page : <b>' . $page->getLibelle() . '</b>';
        }

        $subPageIds = [];
        foreach ($entity->getSubPages() as $subPage) {
            $subPageEntity = $subPage->getPage();
            if (!$subPageEntity) {
                continue;
            }

            $subPageMenuId = $subPageEntity->getId();

            if ($subPageMenuId === $pageId) {
                return 'La page parent et une sous-page ne peuvent pas être identiques.';
            }

            if (in_array($subPageMenuId, $subPageIds, true)) {
                return 'Vous avez sélectionné deux fois la même sous-page.';
            }
            $subPageIds[] = $subPageMenuId;

            if ($this->menuFooterRepository->isPageUsedAsMenuFooterPage($subPageMenuId, $excludeMenuFooterId)) {
                return 'La sous-page est déjà utilisée comme menu footer : <b>' . $subPageEntity->getLibelle() . '</b>';
            }

            if ($this->menuFooterRepository->isPageUsedAsSubPageFooter($subPageMenuId, $subPage->getId())) {
                return 'Cette sous-page est déjà utilisée : <b>' . $subPageEntity->getLibelle() . '</b>';
            }
        }

        return null;
    }

    private function abortMenuFooterWithMessage(string $message): void
    {
        $this->requestStack->getSession()->getFlashBag()->add('warning', $message);
        $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
        $response->send();
        exit;
    }
}
