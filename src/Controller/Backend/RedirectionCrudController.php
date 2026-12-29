<?php

namespace App\Controller\Backend;

use App\Repository\RedirectionRepository;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use App\Entity\Redirection;
use App\Entity\RedirectionAuto;
use App\Repository\PageRepository;
use App\Repository\RedirectionsAutoRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\UrlField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpKernel\KernelInterface;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class RedirectionCrudController extends AbstractCrudController
{
    private $htaccessPath;
    private $pattern;

    public function __construct(
        private KernelInterface $kernel,
        private EntityManagerInterface $entityManager,
        private RedirectionRepository $redirectionRepository,
        private RequestStack $requestStack,
        private AdminUrlGenerator $adminUrlGenerator,
        private RedirectionsAutoRepository $redirectionsAutoRepository,
        private PageRepository $pageRepository
    ) {
        $this->htaccessPath = $kernel->getProjectDir() . '/public/.htaccess';
        if (!is_readable($this->htaccessPath)) {
            $this->htaccessPath = $kernel->getProjectDir() . '/.htaccess';
        }
        if ($_ENV['APP_ENV'] == 'dev') {
               $this->pattern = '/infocancer-preprod\/(.*)/';
        } else {
            $this->pattern = '/infocancer\/(.*)/';
        }
    }

    public function configureAssets(Assets $assets): Assets
    {
        return $assets
            ->addJsFile('custom-bo/js/redirectAuto/redirect.js');
    }

    public static function getEntityFqcn(): string
    {
        return Redirection::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $url = $this->adminUrlGenerator
            ->setController(LibRedirectCrudController::class)
            ->setAction(Action::NEW)
            ->generateUrl();
        $importRedirections = Action::new('importRedirection', 'Import xlsx', 'fa-solid fa-file-import ')
            ->linkToUrl($url)
            ->createAsGlobalAction();

        $exportRedirections = Action::new('exportAllPageRedirection', 'Export xlsx', 'fa-solid fa-file-export ')
            ->linkToRoute('export_redirections')
            ->createAsGlobalAction();

        return $actions
            ->add(Crud::PAGE_INDEX, $importRedirections)
            ->add(Crud::PAGE_INDEX, $exportRedirections)
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->update(Crud::PAGE_INDEX, Action::NEW, function (Action $action) {
                return $action->setLabel('Ajouter une redirection');
            });
    }

    public function configureCrud(Crud $crud): Crud
    {
        $crud
            ->overrideTemplate('crud/new', 'bundles/EasyAdminBundle/crud/redirectionHtaccess/new_custom.html.twig')
            ->setEntityLabelInPlural(' une redirection ')
            ->setEntityLabelInSingular(' une redirection ')
            ->setPageTitle("index", "Toutes les redirections HTACCESS")
            ->setPageTitle("new", "Ajouter une redirection HTACCESS")
            ->setPageTitle("edit", "Modifier une redirection HTACCESS");

        return $crud;
    }

    public function configureFields(string $pageName): iterable
    {
        $fields = [
            IdField::new('id')
                ->hideOnForm(),

            UrlField::new('sourceUrl', 'Ancienne URL'),
            UrlField::new('destinationUrl', 'Nouvelle URL'),
            TextField::new('sourceUrl', 'Ancienne URL')->setRequired(true)->setColumns(12)->onlyOnForms(),
            TextField::new('destinationUrl', 'Nouvelle URL')->setRequired(true)->setColumns(12)->onlyOnForms(),
            DateField::new('createdAt', 'Ajoutée le')->onlyOnIndex(),
            DateField::new('updatedAt', 'Modifiée le')->onlyOnIndex()

        ];
        return $fields;
    }

    #[Route('/admin_5AIC/export/redirections', name: 'export_redirections')]
    public function exportPagesOffline()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $allRedirections = $this->redirectionRepository->findAll();
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Ancienne URL');
        $sheet->setCellValue('C1', 'Nouvelle URL');
        foreach ($allRedirections as $index => $r) {
            $sheet->setCellValue('A' . ($index + 2), $r->getId());
            $sheet->setCellValue('B' . ($index + 2), $r->getSourceUrl());
            $sheet->setCellValue('C' . ($index + 2), $r->getDestinationUrl());
        }
        $writer = new Xlsx($spreadsheet);
        // Specify the directory to save the file
        $excelDirectory = $this->getParameter('kernel.project_dir') . '/public/Pages/';
        if (!is_dir($excelDirectory) && !mkdir($excelDirectory, 0775, true) && !is_dir($excelDirectory)) {
            throw new \RuntimeException(sprintf('Impossible de créer le répertoire %s', $excelDirectory));
        }
        $currentDate = date('Y-m-d'); // Change the format if needed
        $filename = 'redirection-pages-' . $currentDate . '.xlsx';
        $filePath = $excelDirectory . $filename;
        // Save the Excel file to the specified directory
        $writer->save($filePath);
        // Create a BinaryFileResponse to serve the file for download
        $response = new BinaryFileResponse($filePath);
        $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_ATTACHMENT, $filename);

        // Return the response to trigger the file download
        return $response;
    }

    #[Route('/admin_5AIC/checked/redirect/searchConsole', name: 'deplacer_redirect_to_red_auto')] //just for change old url existant 

    public function setFirstSlugForAllPages(): Response
    {

        $redirectionBySearchConsole = $this->redirectionRepository->findAll();
        foreach ($redirectionBySearchConsole as $redirection) {

            $path = self::matchesUrl($redirection); // $path is a array ["oldUrl" , "newUrl"]
            if (!empty($path)) {
                //get first text from url and find in table Page
                $firstSlug = explode('/', $path['newUrl']);
                $pageExist =  $this->pageRepository->findBy(['url' => $firstSlug]);
                if (!empty($pageExist)) {
                    //save inside table redirection auto
                    $saved =  self::saveRedirectionAuto($path);
                    if ($saved) {
                        //rmove from table Redirection
                        self::RemoveRedirection($redirection);
                    }
                } else {
                    continue;
                }
            } else {
                continue;
            }
        }
        return new Response(
            'Good'
        );
    }

    #[Route('/admin_5AIC/checked/redirect/searchConsole_2', name: 'deplacer_redirect_to_red_auto_2')] //just for change old url existant 

    public function setFirstSlugForAllPagestest2(): Response
    {

        $redirectionBySearchConsole = $this->redirectionRepository->findAll();
        foreach ($redirectionBySearchConsole as $redirection) {

            $path = self::matchesUrl2($redirection); // $path is a array ["oldUrl" , "newUrl"]
            if (!empty($path)) {
                //get first text from url and find in table Page
                $firstSlug = explode('/', $path['newUrl']);
                $pageExist =  $this->pageRepository->findBy(['url' => $firstSlug]);
                if (!empty($pageExist)) {
                    //save inside table redirection auto
                    $saved =  self::saveRedirectionAuto($path);
                    if ($saved) {
                        //rmove from table Redirection
                        self::RemoveRedirection($redirection);
                    }
                } else {
                    continue;
                }
            } else {
                continue;
            }
        }
        return new Response(
            'Good'
        );
    }

    #[Route('/admin_5AIC/diff_htaccess', name: 'diff_htaccess')]
    public function getDiffHtaccess()
    {
        $redirection = $this->redirectionRepository->findAll();
        $linksNotExist = [];
        foreach ($redirection as $index => $redirect) {
            $pergMatchBadUrl = self::pregMatchUrl($redirect->getSourceUrl());
            $LineExist = self::doesLineExistInHtaccess("Redirect 301 " . '/' . rtrim($pergMatchBadUrl, '/'));
            if (!$LineExist) {
                $linksNotExist[$index]['ID'] = $redirect->getId();
                $linksNotExist[$index]['sourceUrl'] = $redirect->getSourceUrl();
                $linksNotExist[$index]['destinationUrl'] = $redirect->getDestinationUrl();
            }
        }

        // Nom du fichier CSV
        $filename = 'links_not_exist.csv';

        // Appeler la fonction pour écrire les liens dans un fichier CSV
        $csvContent = $this->writeLinksToCSV($linksNotExist);

        // Créer la réponse pour le téléchargement du fichier
        $response = new Response($csvContent);

        // Définir les en-têtes pour le téléchargement du fichier
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        return $response;
    }

    /**
     * Fonction pour écrire les liens dans un fichier CSV en mémoire
     *
     * @param array $links
     * @return string
     */
    private function writeLinksToCSV(array $links)
    {
        $handle = fopen('php://memory', 'r+');

        // Ajouter l'en-tête du fichier CSV
        fputcsv($handle, ['sourceUrl', 'destinationUrl']);

        // Ajouter les données
        foreach ($links as $link) {
            fputcsv($handle, $link);
        }

        // Rewind le handle pour lire son contenu
        rewind($handle);

        // Lire le contenu et le retourner
        $content = stream_get_contents($handle);
        fclose($handle);

        return $content;
    }

 /*    private function writeLinksToCSV($linksNotExist, $filename)
    {
        // Ouvrir le fichier en mode écriture ('w')
        $file = fopen($filename, 'w');

        // Vérifier si le fichier a été ouvert avec succès
        if ($file === false) {
            throw new \Exception("Erreur : impossible d'ouvrir le fichier $filename.");
        }

        // Écrire l'en-tête du fichier CSV
        fputcsv($file, ['Source URL', 'Destination URL']);

        // Écrire chaque lien dans le fichier CSV
        foreach ($linksNotExist as $link) {
            fputcsv($file, [$link['sourceUrl'], $link['destinationUrl']]);
        }

        // Fermer le fichier
        fclose($file);
    }
 */

    private function pregMatchUrl($url)
    {
        if (preg_match($this->pattern, $url, $matches)) {
            return $matches[1] ?? null;
        }

        return null;
    }


    private function doesLineExistInHtaccess($redirectFrom)
    {
        if (!is_readable($this->htaccessPath)) {
            return false;
        }

        $lines = file($this->htaccessPath);
        if ($lines === false) {
            return false;
        }

        foreach ($lines as $line) {
            if (strpos($line, $redirectFrom) !== false) {
                return true;
            }
        }

        return false;
    }

    private function saveRedirectionAuto($path)
    {
        $redirecctionAuto = new RedirectionAuto();
        $redirecctionAuto->setOldUrl($path['oldUrl']);
        $redirecctionAuto->setNewUrl($path['newUrl']);
        $this->entityManager->persist($redirecctionAuto);
        $this->entityManager->flush();
        return true;
    }

    private function RemoveRedirection(Redirection $redirection)
    {
        $this->entityManager->remove($redirection);
        $this->entityManager->flush();
    }


    //verfier les url terminer .html/ ou nn 


    /**
     * Check url finied with .html/ 
     * If exist get text between infocancer/ and .html/
     * Save them in table redirection auto
     */
    private function matchesUrl(Redirection $redirection)
    {
        $urls = [];
        $oldUrl = $redirection->getSourceUrl();
        $newUrl = $redirection->getDestinationUrl();
        $existOldUrl = $this->urlEndsWithHtml($oldUrl);
        $existNewUrl = $this->urlEndsWithHtml($newUrl);
        if ($existNewUrl && $existOldUrl) {
            // Utilisation de preg_match pour extraire la partie de l'URL après "infocancer/"
            if (preg_match($this->pattern, $oldUrl, $matches)) {
                // $matches[1] contient la partie capturée de l'URL après "infocancer/"
                $path = $matches[1];

                // Supprimer le slash final si présent
                $path = rtrim($path, '/');

                // Supprimer ".html" à la fin si présent
                $path = preg_replace('/\.html$/', '', $path);

                $urls['oldUrl'] = $path; // Affiche: en-savoir-plus/le-cancer/la-nomenclature-des-tumeurs
            } else {
                $urls['oldUrl'] = null;
            }

            // Utilisation de preg_match pour extraire la partie de l'URL après "infocancer/"
            if (preg_match($this->pattern, $newUrl, $matches)) {
                // $matches[1] contient la partie capturée de l'URL après "infocancer/"
                $path = $matches[1];

                // Supprimer le slash final si présent
                $path = rtrim($path, '/');

                // Supprimer ".html" à la fin si présent
                $path = preg_replace(
                    '/\.html$/',
                    '',
                    $path
                );

                $urls['newUrl'] = $path; // Affiche: en-savoir-plus/le-cancer/la-nomenclature-des-tumeurs
            } else {
                $urls['newUrl'] = null;
            }
        }
        return $urls;
    }

    private function matchesUrl2(Redirection $redirection)
    {
        $urls = [];
        $oldUrl = $redirection->getSourceUrl();
        $newUrl = $redirection->getDestinationUrl();
        // Utilisation de preg_match pour extraire la partie de l'URL après "infocancer/"
        if (preg_match($this->pattern, $oldUrl, $matches)) {
            $path = rtrim($matches[1], '/');
            $urls['oldUrl'] = preg_replace('/\.html$/', '', $path);
        } else {
            return [];
        }

        if (preg_match($this->pattern, $newUrl, $matches)) {
            $path = rtrim($matches[1], '/');
            $urls['newUrl'] = preg_replace('/\.html$/', '', $path);
        } else {
            return [];
        }

        return $urls;
    }

    private function urlEndsWithHtml(?string $url): bool
    {
        return $url !== null && preg_match('/\.html\/?$/', $url) === 1;
    }

    // Vérifier si l'URL se termine par .html ou .html/

    private function checkUrlTermineParHtml($url)
    {
        $path = $url;
        if (preg_match('/\.html\/?$/', $url)) {
            $path = preg_replace(
                '/\.html$/',
                '',
                $url
            );
        }
        return $path;
    }

    /**
     * SELECT *
FROM votre_table
WHERE votre_colonne LIKE '%.html' OR votre_colonne LIKE '%.html/';

     */
}
