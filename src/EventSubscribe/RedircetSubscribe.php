<?php

namespace App\EventSubscribe;

use App\Controller\Backend\RedirectionCrudController;
use App\Entity\LibRedirect;
use App\Entity\Redirection;
use App\Repository\PageRepository;
use App\Repository\RedirectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityDeletedEvent;
use Exception;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;


class RedircetSubscribe implements EventSubscriberInterface
{
    private $htaccessPath;
    private $pattern;
    private $msgSuccess;
    private $msgWarning;
    private $msgSuccessRemove;
    private $msgWarningUrl;
    private $msgWarningFileExcel;
    private $msgSuccessAdded;
    private $msgFileNotFound;
    public function __construct(
        private EntityManagerInterface $em,
        private RedirectionRepository $redirectionRepository,
        private UrlGeneratorInterface $urlGenerator,
        private RequestStack $requestStack,
        private KernelInterface $kernel,
        private AdminUrlGenerator $adminUrlGenerator,
        private EntitySubscribe $entitySubscribe,
        private PageRepository $pageRepository

    ) {
        $this->htaccessPath = '.htaccess';
        $this->pattern = "~/" . $_ENV['PATTERN_REDIRECT'] . "(/.*)?$~";
        $this->msgSuccess = 'La redirection a été enregistrée.';
        $this->msgWarning = 'Cette redirection existe déjà.';
        $this->msgSuccessRemove = 'La redirection a été supprimée.';
        $this->msgWarningUrl = 'Vérifiez votre ancienne URL.';
        $this->msgWarningFileExcel = 'Vérifiez votre fichier Excel.';
        $this->msgSuccessAdded = 'Les redirections ont été enregistrées.';
        $this->msgFileNotFound = 'Le fichier spécifié est introuvable.';
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => ['addRedirectFromHtaccess', 1],
            BeforeEntityUpdatedEvent::class => ['updateRedirectFromHtaccess', 3],
            BeforeEntityDeletedEvent::class => ['removeRedirectFromHtacces', 4],
            AfterEntityPersistedEvent::class => ['handleAfterPersist', 5],
        ];
    }

    public function handleAfterPersist(AfterEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if (!$entity instanceof LibRedirect) {
            return;
        }
        self::AfterImporFileRedirect($entity);
    }



    public function addRedirectFromHtaccess(BeforeEntityPersistedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if (!$entity instanceof Redirection) {
            return;
        }
        $badUrlExist = $this->redirectionRepository->redirectionExist($entity->getSourceUrl());
        $correctUrlExist = $this->redirectionRepository->checkCorrectUrl($entity->getDestinationUrl());
        if ($entity->getSourceUrl() == $entity->getDestinationUrl()) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if ($badUrlExist && $correctUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', $this->msgWarning);
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if ($badUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Ancienne URL : "<b>' . $entity->getSourceUrl() . '</b>"  existe déjà.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if ($correctUrlExist) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Nouvelle URL : "<b>' . $entity->getDestinationUrl() . '</b>" existe déjà.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        //check le lien destionation existe ou nn 
        $newUrl = $this->entitySubscribe->removeExtentionHTML($entity->getDestinationUrl());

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

        self::readFileHtaccess($entity, 'add');
        self::cleanHtaccessFile();

        //save in redirection auto 
        $result = $this->entitySubscribe->saveInRedirectionAuto($entity);
    }

    public function removeRedirectFromHtacces(BeforeEntityDeletedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof LibRedirect) {
            $fileName = $entity->getFile();
            $filePath = $this->kernel->getProjectDir() . '/public/uploads/filesRedirect/' . $entity->getFile();
            if (file_exists($filePath)) {
                if (unlink($filePath)) {
                    //echo 'File deleted successfully.';
                } else {
                    //  echo 'Unable to delete the file.';
                }
            } else {
                return new Exception('File not found');
            }
        }

        if ($entity instanceof Redirection) {
            self::readFileHtaccess($entity, 'remove');
            self::cleanHtaccessFile();
        }



        if (!$entity instanceof Redirection || !$entity instanceof LibRedirect) {
            return;
        }
    }

    public function updateRedirectFromHtaccess(BeforeEntityUpdatedEvent $event)
    {
        $entity = $event->getEntityInstance();
        if (!$entity instanceof Redirection) {
            return;
        }
        //todo remove this
        //$existInDataBase = $this->redirectionRepository->findOneBy(['sourceUrl' => $entity->getSourceUrl()]);
        $unitOfWork = $this->em->getUnitOfWork();
        $originalEntityData = $unitOfWork->getOriginalEntityData($entity);

        $pergMatchBadUrl = self::pregMatchUrl($entity->getSourceUrl());
        $pergMatchCorrectUrl = self::pregMatchUrl($entity->getDestinationUrl());


        //check le lien destionation existe ou nn 
        $newUrl = $this->entitySubscribe->removeExtentionHTML($entity->getDestinationUrl());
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

        if ($entity->getSourceUrl() == $entity->getDestinationUrl()) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }

        if (
            $originalEntityData['sourceUrl'] == $entity->getSourceUrl()
            && $originalEntityData['destinationUrl'] == $entity->getDestinationUrl()
        ) {
            $this->requestStack->getSession()->getFlashBag()->add('success', 'Aucune modification enregistrée.');
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        } elseif (
            $originalEntityData['sourceUrl'] != $entity->getSourceUrl()
            && $originalEntityData['destinationUrl'] == $entity->getDestinationUrl()
        ) {
            $existUrlBadInDatabase = $this->redirectionRepository->checkCorrectUrl($entity->getSourceUrl());
            $existUrlBadInDatabaseAtDestination = $this->redirectionRepository->checkAncientExistInNouvelle($entity->getSourceUrl());
            if (count($existUrlBadInDatabaseAtDestination) > 0) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette URL' . $entity->getSourceUrl() . '</b>" existe déjà utilser pour la redirections.');
                //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }
            if (count($existUrlBadInDatabase) > 0) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette URL' . $entity->getDestinationUrl() . '</b>" existe déjà.');
                //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }
            $removeRedirect = self::removeRedirectFromDBAndHtaccess($entity);
            self::readFileHtaccess($entity, 'add');
            $entity->setUpdatedAt(new \DateTime());
            self::cleanHtaccessFile();
        } elseif (
            $originalEntityData['sourceUrl'] == $entity->getSourceUrl()
            && $originalEntityData['destinationUrl'] != $entity->getDestinationUrl()
        ) {
            $badUrlExistInNouvelle = $this->redirectionRepository->checkCorrectUrl($entity->getDestinationUrl()); //check ifAncienne existe in nouvelle
            if (count($badUrlExistInNouvelle) > 0) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette URL ' . $entity->getDestinationUrl() . '</b>" existe déjà.');
                //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }
            self::removeRedirectFromDBAndHtaccess($entity);
            self::readFileHtaccess($entity, 'add');
            $entity->setUpdatedAt(new \DateTime());
            self::cleanHtaccessFile();
        } else {
            $existUrlBadInDatabase = $this->redirectionRepository->checkCorrectUrl($entity->getSourceUrl());
            $existUrlBadInDatabaseAtDestination = $this->redirectionRepository->checkAncientExistInNouvelle($entity->getSourceUrl());
            $badUrlExistInNouvelle = $this->redirectionRepository->checkCorrectUrl($entity->getDestinationUrl()); //check ifAncienne existe in nouvelle
            if (count($badUrlExistInNouvelle) > 0 || count($existUrlBadInDatabase) > 0 || count($existUrlBadInDatabaseAtDestination) > 0) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette URL ' . $entity->getDestinationUrl() . '</b>" existe déjà.');
                //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }
            self::removeRedirectFromDBAndHtaccess($entity);
            self::readFileHtaccess($entity, 'add');
            $entity->setUpdatedAt(new \DateTime());
            self::cleanHtaccessFile();
        }
    }

    private function readFileHtaccess(Redirection $entity, $action)
    {
        try {
            if (file_exists($this->htaccessPath)) {
                $htaccessContents = file_get_contents($this->htaccessPath);
                if ($action == 'add') {
                    self::addRedirect($entity);
                } elseif ($action == 'remove') {
                    self::removeRedirect($entity);
                }
            } else {
                throw new Exception('File not found');
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    private function addRedirect(Redirection $entity)
    {
        $correctUrl = $entity->getDestinationUrl();
        $pergMatchBadUrl = self::pregMatchUrl($entity->getSourceUrl());
        $pergMatchCorrectUrl = self::pregMatchUrl($entity->getDestinationUrl());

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
        /*      if (preg_match($this->pattern, $entity->getSourceUrl(), $matches)) {
                 $badUrl = $matches[0];
             } else {
                 $this->requestStack->getSession()->getFlashBag()->add('warning', $this->msgWarningUrl);
                 //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
                 $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                 $response->send();
                 exit;
             } */
        $LineExist = self::doesLineExistInHtaccess("Redirect 301 " . $pergMatchBadUrl);
        if (!$LineExist) {
            $newHtaccessContent = "\nRedirect 301 " . $pergMatchBadUrl . " " . $correctUrl . "\n";
            file_put_contents($this->htaccessPath, $newHtaccessContent, FILE_APPEND | LOCK_EX);
            $this->requestStack->getSession()->getFlashBag()->add('success', $this->msgSuccess);
        }
    }

    private function removeRedirect(Redirection $entity)
    {
        $lines = file($this->htaccessPath);     // Read the entire file into an array
        if (preg_match($this->pattern, $entity->getSourceUrl(), $matches)) {
            $redirectFrom = $matches[0];
        } else {
            $this->requestStack->getSession()->getFlashBag()->add('warning', $this->msgWarningUrl);
            //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }
        $LineExist = self::doesLineExistInHtaccess("Redirect 301 " . $redirectFrom);
        if ($LineExist) {
            // Filter out the line to be removed
            $filteredLines = array_filter($lines, function ($line) use ($redirectFrom) {
                return strpos($line, 'Redirect 301 ' . $redirectFrom) === false;
            });
            // Write the filtered lines back to the file
            file_put_contents($this->htaccessPath, implode('', $filteredLines));
            $this->requestStack->getSession()->getFlashBag()->add('success', $this->msgSuccessRemove);
        } else {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'Cette redirection n\'exite pas dans le fichier htaccess.');
            $url = $this->adminUrlGenerator
                ->setController(RedirectionCrudController::class)
                ->setAction(Action::INDEX)
                ->generateUrl();
            $response = new RedirectResponse($url);
            $response->send();
            exit;
        }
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

    private function removeRedirectFromDBAndHtaccess($entity)
    {
        $unitOfWork = $this->em->getUnitOfWork();
        $originalEntityData = $unitOfWork->getOriginalEntityData($entity);
        $lines = file($this->htaccessPath);     // Read the entire file into an array
        if (preg_match($this->pattern, $originalEntityData['sourceUrl'], $matches)) {
            $redirectFrom = $matches[0];
        } else {
            $this->requestStack->getSession()->getFlashBag()->add('warning', $this->msgWarningUrl);
            //   $response = new RedirectResponse($this->requestStack->getCurrentRequest()->request->get('referrer'));
            $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
            $response->send();
            exit;
        }
        // Filter out the line to be removed
        $filteredLines = array_filter($lines, function ($line) use ($redirectFrom) {
            return strpos($line, 'Redirect 301 ' . $redirectFrom) === false;
        });
        // Write the filtered lines back to the file
        file_put_contents($this->htaccessPath, implode('', $filteredLines));

        //from db
        /*        $originRedirect = $this->redirectionRepository->findOneBy(['id' => $originalEntityData['id']]);
        if ($originRedirect) {
            $this->em->remove($originRedirect);
            $this->em->flush();
        } */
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

    private function AfterImporFileRedirect(LibRedirect $entity)
    {

        $lastIdBeforeImport = $this->redirectionRepository->getLastId();
        $warningMesagesDuplicate = array();
        $emptyCell = [];
        $warnigUrl = [];
        $filePath = $this->kernel->getProjectDir() . '/public/uploads/filesRedirect/' . $entity->getFile();
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestDataRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            //Controller if each cell is empty
            if (empty($sheet->getCell('B' . $row)->getValue()) || empty($sheet->getCell('B' . $row)->getValue())) {
                $emptyCell[] = $row;
                continue;
            }
            if (
                $sheet->getCell('B' . $row)->getValue() == $sheet->getCell('B' . $row)->getValue()
            ) {
                $this->requestStack->getSession()->getFlashBag()->add('warning', 'Les deux URLs sont identiques.');
                $response = new RedirectResponse($this->requestStack->getCurrentRequest()->getRequestUri());
                $response->send();
                exit;
            }
            $badUrl = rtrim($sheet->getCell('B' . $row)->getValue(), "/");
            $completeUrl = $badUrl;
            $correctUrl = $sheet->getCell('C' . $row)->getValue();
            //  $existInDataBase = $this->redirectionRepository->findOneBy(['sourceUrl' => $badUrl]);
            //Control if each url exist or non , if exist return infos else save
            $badUrlExist = $this->redirectionRepository->redirectionExist(str_replace("\n", "", $badUrl));

            $correctUrlExist = $this->redirectionRepository->checkCorrectUrl(str_replace("\n", "", $correctUrl));

            if ($badUrlExist || $correctUrlExist) {
                $warningMesagesDuplicate[] =
                    [
                        'title' => 'URL en double',
                        'id' => $row,
                        'erreur' => 'Existe',
                        'A' => $badUrlExist ? '<b>' . $badUrl . '</b>' : $badUrl,
                        'B' => $correctUrlExist ? '<b>' . $correctUrl . '</b>' : $correctUrl,

                    ];
                continue;
            } else {
                //add line in htaccess
                if (file_exists($filePath)) {
                    // Read the contents of the .htaccess file
                    $htaccessContents = file_get_contents($filePath);
                    $pergMatchBadUrl = self::pregMatchUrl($badUrl);
                    $pergMatchCorrectUrl = self::pregMatchUrl($correctUrl);
                    if (!$pergMatchBadUrl || !$pergMatchCorrectUrl) {
                        $warnigUrl[] = [
                            'title' => 'Mauvaise URL',
                            'id' => $row,
                            'erreur' => 'Url',
                            'A' => !$pergMatchBadUrl ? '<b>' . $badUrl . '</b>' : $badUrl,
                            'B' => !$pergMatchCorrectUrl ? '<b>' . $correctUrl . '</b>' : $correctUrl,
                        ];
                        continue;
                    }
                    $newHtaccessContent = "\nRedirect 301 " . $pergMatchBadUrl . " " . $correctUrl . "\n";
                    // Write to the .htaccess file
                    file_put_contents($this->htaccessPath, $newHtaccessContent, FILE_APPEND | LOCK_EX);

                    $redirectNew = new Redirection();
                    $redirectNew->setSourceUrl($completeUrl);
                    $redirectNew->setDestinationUrl($correctUrl);
                    $this->em->persist($redirectNew);
                    $this->em->flush();
                    self::cleanHtaccessFile();
                } else {
                    $this->requestStack->getSession()->getFlashBag()->add('warning', $this->msgFileNotFound);
                    $url = $this->adminUrlGenerator
                        ->setController(RedirectionCrudController::class)
                        ->setAction(Action::INDEX)
                        ->generateUrl();
                    $response = new RedirectResponse($url);
                    $response->send();
                }
            }
        }
        if (count($warnigUrl) > 0) {
            self::displayAlertTable($warnigUrl);
        }

        if (count($warningMesagesDuplicate) > 0) {
            self::displayAlertTable($warningMesagesDuplicate);
        }

        if (!empty($emptyCell)) {
            $this->requestStack->getSession()->getFlashBag()->add('warning', "Voici les cellules qui ont détecté le vide <b>" . implode(',', $emptyCell) . "</b> .");
        }
        $lastIdAfterImport = $this->redirectionRepository->getLastId();
        if ($lastIdAfterImport != $lastIdBeforeImport) {
            $this->requestStack->getSession()->getFlashBag()->add('success', $this->msgSuccessAdded);
        } else {
            $this->requestStack->getSession()->getFlashBag()->add('success', $this->msgSuccessAdded);
        }

        $url = $this->adminUrlGenerator
            ->setController(RedirectionCrudController::class)
            ->setAction(Action::INDEX)
            ->generateUrl();
        $response = new RedirectResponse($url);
        $response->send();
        exit;
    }

    private function displayAlertTable($data)
    {
        $table = '
<h4>' . $data[0]['title'] . '</h4>
<table class="table table-striped">
   <thead>
      <tr>
         <th scope="col">#</th>
         <th scope="col">Erreur</th>
         <th scope="col">A</th>
         <th scope="col">B</th>
      </tr>
   </thead>
   <tbody>
      ';
        foreach ($data as $value) {
            $table .= '
      <tr>
         <th scope="row">' . $value['id'] . '</th>
         <td>' . $value['erreur'] . '</td>
         <td>' . $value['A'] . '</td>
         <td>' . $value['B'] . '</td>
      </tr>
      ';
        }
        $table .= '
   </tbody>
</table>
';
        $this->requestStack->getSession()->getFlashBag()->add('warning', $table);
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
}
