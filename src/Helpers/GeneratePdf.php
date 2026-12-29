<?php

namespace App\Helpers;

use App\Entity\Glossary;
use DOMDocument;
use Dompdf\Dompdf;
use Dompdf\Options as DompdfOptions;
use DOMXPath;
use Error;
use Exception;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\String\Slugger\SluggerInterface;
use Twig\Environment;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GeneratePdf
{
    public function __construct(
        private Environment  $twig,
        private ParameterBagInterface $params,
        private HttpClientInterface $httpClient,
        private SluggerInterface $slugger
    ){}

    public  function getMimeTymeImageFromPath($pathImage)
    {
        // $imageInfo = getimagesize($pathImage);
        // $mimeType = '';
        // if ($imageInfo !== false) {
        //     $mimeType = $imageInfo['mime'];
        // }
        // return $mimeType;

        $response = $this->httpClient->request('HEAD', $pathImage, [
            'headers' => [
                'Cache-Control' => 'no-cache',
            ],
            'auth_basic' => ['arcagy', 'arcagy'],
        ]);

         if ($response->getStatusCode() === 200) {
            $headers = $response->getHeaders();
            $mimeType = $headers['content-type'][0] ?? null;
            
            return $mimeType;
        } else {
            return false;
        }
    }

    public function getImageAsBase64($imageUrl)
    {
        $response = $this->httpClient->request('GET', $imageUrl, [
            'auth_basic' => ['arcagy', 'arcagy'],
        ]);

        if ($response->getStatusCode() === 200) {
            $imageContent = $response->getContent();
            return base64_encode($imageContent);
        }

        return false;
    }

    public function buildFileName(string $menuUrl, ?string $title, int $id): string
    {
        $paragraphSlug = $this->slugger->slug((string) $title)->lower();

        return $menuUrl . '-' . $paragraphSlug . '-' . $id . '.pdf';
    }

    public function createPdfFromTemplate(string $templatePath, array $data, $entity)
    {
        try {
            // Render the Twig template
            $html = $this->twig->render($templatePath, ['data' => $data]);

            // Create and configure Dompdf instance
            $pdfOptions = new DompdfOptions();
            $pdfOptions->set('isPhpEnabled', true); // Activez l'exécution de PHP
            $pdfOptions->set('defaultFont', 'Arial');
            $pdfOptions->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($pdfOptions);
            $dompdf->loadHtml($html);

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4', 'portrait');

            // Render the HTML as PDF
            $dompdf->render();

            // Générez une chaîne de nom de fichier unique pour le PDF
            $filesystem = new Filesystem();

            // Exemple de nom de fichier : PageName-ttleParag-IdParag.pdf
            $fileName = $this->buildFileName((string) $data['urlPage'], $data['titleParag'], (int) $data['idParag']);

            if ($entity instanceof Glossary) {
                $fullPath = $this->params->get('pdf_glossaire_directory') . '/' . $fileName;
            } else {
                $fullPath = $this->params->get('pdf_directory') . '/' . $fileName;
            }

            // Si le fichier existe, le mettre à jour
            if ($filesystem->exists($fullPath)) {
                $filesystem->remove($fullPath); // Supprimer l'ancien fichier si nécessaire
            }

            // Écrire le nouveau contenu PDF
            $filesystem->dumpFile($fullPath, $dompdf->output());

            return $fileName;
        } catch (Exception $e) {
            // En cas d'erreur
            throw new Error('Erreur lors de la génération du PDF', 0, $e);
        }
    }


    public function generateGlossaireToPdf(string $templatePath, array $data, $entity)
    {
        try {
            // Render the Twig template
            $html = $this->twig->render($templatePath, ['data' => $data]);
            // Create and configure Dompdf instance
            $pdfOptions = new DompdfOptions();
            $pdfOptions->set('isPhpEnabled', true); // Activez l'exécution de PHP
            $pdfOptions->set('defaultFont', 'Arial');
            $pdfOptions->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($pdfOptions);
            $dompdf->loadHtml($html);
            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('A4', 'portrait');
            // Render the HTML as PDF
            $dompdf->render();
            // Générez une chaîne de nom de fichier unique pour le PDF
            $filesystem = new Filesystem();
            //example name de file : PageName-ttleParag-IdParag.pdf
           // $pergeFileName = mb_strtolower(str_replace(' ', '-', $data['titlePage']));
            $fileName = $data['urlPage'] . '-' . $entity->getId() . '.pdf';
            if ($entity instanceof Glossary) {
                $fullPath = $this->params->get('pdf_glossaire_directory') . '/' . $fileName;
            } else {
                $fullPath = $this->params->get('pdf_directory') . '/' . $fileName;
            }
            $filesystem->dumpFile($fullPath, $dompdf->output());
            return $fileName;
        } catch (Exception $e) {
            dd($e->getMessage());
            throw new Error('Erreur lors de la génération du PDF', 0, $e);
        }
    }

    public function modifyHtmlContent($htmlContent)
    {
        // Créer une nouvelle instance de DOMDocument
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        // Créer une nouvelle instance de DOMXPath pour effectuer des requêtes XPath dans le document
        $xpath = new DOMXPath($dom);

        // Récupérer tous les éléments
        $allElements = $xpath->query("//*[not(ancestor::table) and not(self::span and ancestor::table)]");

        foreach ($allElements as $element) {
            // Vérifier si l'élément est différent de tr, th, et td
            if (!in_array(strtolower($element->tagName), ['tr', 'th', 'td'])) {
                if ($element->hasAttribute('style')) {
                    // Récupérer et modifier la valeur actuelle de l'attribut style
                    $style = $element->getAttribute('style');
                    $newStyle = preg_replace("/color:\s*[^;]+;/i", "color: black;", $style);
                    $element->setAttribute('style', $newStyle);
                }
            }
        }

        // Liste des balises à traiter pour suppression de styles
        $tags = ['table', 'tbody', 'tr', 'th', 'td', 'ul', 'li', 'ol'];

        foreach ($tags as $tag) {
            $elements = $xpath->query("//" . $tag);
            foreach ($elements as $element) {
                $element->removeAttribute('style');
                $element->removeAttribute('width');
                $element->removeAttribute('cellpadding');
                $element->removeAttribute('cellspacing');
            }
        }

        // Traitement des tables pour ajout de styles de base et personnalisations
        $tables = $dom->getElementsByTagName('table');
        foreach ($tables as $table) {
            $table->setAttribute('border', '1');
            $firstRow = $xpath->query('.//tr', $table)->item(0);
            if ($firstRow) {
                foreach ($firstRow->childNodes as $child) {
                    if ($child->nodeName === 'th' || $child->nodeName === 'td' || $child->nodeName === 'th span') {
                        $child->setAttribute('style', 'background-color: #d96c39; color: white; font-size: 14px; letter-spacing: 2px; text-transform: uppercase; padding: 10px !important;');
                    }
                }
            }
        }

        // Retourner le HTML modifié
        return $dom->saveHTML();
    }




    public function changeColorToBlackExceptTableElements($html)
    {
        // Créer une nouvelle instance de DOMDocument
        $dom = new DOMDocument();

        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        // Créer une nouvelle instance de DOMXPath pour effectuer des requêtes XPath dans le document
        $xpath = new DOMXPath($dom);
        // Récupérer tous les éléments
        $allElements = $dom->getElementsByTagName('*');
        //$allElements = $xpath->query("//*[not(ancestor::table) and not(self::span and ancestor::table)]");


        foreach ($allElements as $element) {
            // Vérifier si l'élément est différent de tr, th, et td
            if (!in_array(strtolower($element->tagName), ['table', 'tr', 'th', 'td'])) {
                if ($element->hasAttribute('style')) {
                    // Récupérer la valeur actuelle de l'attribut style
                    $style = $element->getAttribute('style');
                    // Remplacer la couleur dans l'attribut style par noir, tout en préservant les autres propriétés de style
                    $newStyle = preg_replace("/color:\s*[^;]+;/i", "color: black;", $style);
                    // Mettre à jour l'attribut style avec la nouvelle valeur
                    $element->setAttribute('style', $newStyle);
                }
            }
        }


        return $dom->saveHTML();
    }

    public function removeTableStyles($htmlContent)
    {
        $dom = new DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($htmlContent, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $xpath = new DOMXPath($dom);
        // Liste des balises à nettoyer
        $tags = ['table', 'tbody', 'tr', 'th', 'td', 'ul', 'li', 'ol'];

        foreach ($tags as $tag) {
            $elements = $xpath->query("//" . $tag);
            foreach ($elements as $element) {
                $element->removeAttribute('style');
                $element->removeAttribute('width');
                $element->removeAttribute('cellpadding');
                $element->removeAttribute('cellspacing');
            }
        }

        // Ajout de padding aux éléments th et td
        $cells = $xpath->query('//th | //td');
        foreach ($cells as $cell) {
            // Vérifier si le premier enfant est déjà un div pour éviter les doublons
            if ($cell->firstChild && $cell->firstChild->nodeName === 'div') {
                // Le div existe déjà, ajuster seulement le style si nécessaire
                $firstChild = $cell->firstChild;
                $existingStyle = $firstChild->getAttribute('style');
                if (strpos($existingStyle, 'padding') === false) { // Si le style 'padding' n'existe pas
                    $firstChild->setAttribute('style', $existingStyle . ' padding: 10px;'); // Modifiez le padding selon vos besoins
                }
            } else {
                // Pas de div, créer et ajouter un nouveau
                $div = $dom->createElement('div');
                $div->setAttribute('style', 'padding: 10px;'); // Modifiez le padding selon vos besoins
                while ($cell->childNodes->length > 0) {
                    $div->appendChild($cell->childNodes->item(0));
                }
                $cell->appendChild($div);
            }
        }

        $tables = $dom->getElementsByTagName('table');
        foreach ($tables as $table) {
            $table->setAttribute('border', '1');
            $table->setAttribute('cellspacing', '0');
            $table->setAttribute('cellpadding', '0');
            // Trouvez la première ligne de chaque tableau        $tables = $dom->getElementsByTagName('table');

            $firstRow = $xpath->query('.//tr', $table)->item(0);
            if ($firstRow) {
                // Vérifiez si la première ligne utilise <th> ou <td> et appliquez le style de fond
                foreach ($firstRow->childNodes as $child) {
                    if (
                        $child->nodeName === 'th' || $child->nodeName === 'td' || $child->nodeName === 'th span'
                    ) {
                        $child->setAttribute('style', 'background-color: #d96c39 ; color: white; font-size: 11px; letter-spacing: 1px; text-transform: uppercase;   text-align: center; vertical-align: middle;'); // Modifiez la couleur selon vos besoins
                    }
                }
            }
        }

        // Retourner le HTML modifié
        return $dom->saveHTML();
    }


    public function removeAllCssfromTexte($htmlContent)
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
        return  $htmlWithoutStyles;
    }

    public function removeAllAttributesTables($htmlContent)
    {
        $crawler = new Crawler($htmlContent);

        // Sélectionne tous les éléments <table> et <td> et retire leurs attributs
        $crawler->filter('table, td')->each(function (Crawler $node, $i) {
            foreach ($node->getNode(0)->attributes as $attrName => $attrNode) {
                $node->getNode(0)->removeAttribute($attrNode->name);
            }
        });

        // Convertit le Crawler modifié en HTML
        return $crawler->outerHtml();
    }

    public function generateTableWithPadding($rows, $cols, $padding)
    {
        $tableHTML = "<table border=\"1\" cellpadding=\"1\" cellspacing=\"1\" style=\"width:500px;\">\n<tbody>\n";

        for ($row = 0; $row < $rows; $row++) {
            $tableHTML .= "<tr>\n";
            for ($col = 0; $col < $cols; $col++) {
                $tableHTML .= "<td style=\"padding: {$padding}px;\">deux</td>\n";
            }
            $tableHTML .= "</tr>\n";
        }

        $tableHTML .= "</tbody>\n</table>";

        return $tableHTML;
    }
}
