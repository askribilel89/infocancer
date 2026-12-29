<?php

namespace App\Controller\Frontend;

use App\Repository\HomeRepository;
use App\Repository\PageRepository;
use App\Repository\SettingsRepository;
use DOMDocument;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SchemaOrgController extends AbstractController
{

    public function __construct(
        private SettingsRepository $settingsRepository,
        private HomeRepository $homeRepository,
        private PageRepository $pageRepository
    ) {
    }

    public function generateScriptSchemaOrg()
    {
        $output = '<script type="application/ld+json">';
        $output .= self::createOrganizationData();
        $output .= ' </script>';
        $response = new Response($output);
        $response->headers->set('Content-Type', 'application/ld+json');
        return $response;
    }

    public function generateScriptSchemaOrgOfArticle($scientificPage)
    {
        $output = '<script type="application/ld+json">';
        $output .= self::createOrganizationDataOfArticle($scientificPage);
        $output .= ' </script>';
        $response = new Response($output);
        $response->headers->set('Content-Type', 'application/ld+json');
        return $response;
    }



    private function createOrganizationData(): string
    {
        $links = $this->settingsRepository->find(1);
        $home = $this->homeRepository->find(1);

        if (!$links || !$home) {
            throw new HttpException(404, "La ressource demandée n'a pas été trouvée");
        }

        $logo = $_ENV['SITE_URL'] . "/custom-bo/logo.png";
        $url = $_ENV['SITE_URL'];

        $linkFb = $links->getLinkFb();
        $linkTwitter = $links->getLinkTwitter();
        $linkIns = $links->getLinkInstagram();

        $description = $home->getMetaDescription();

        $sameAs = array_filter([
            $linkFb,
            $linkIns,
            $linkTwitter
        ]);

        $organizationData = [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => "Infocancer - Arcagy-gineco",
            "url" => $url,
            "logo" => $logo,
            "description" => $description,
            "address" => [
                "@type" => "PostalAddress",
                "addressCountry" => "France"
            ]
        ];

        if (!empty($sameAs)) {
            $organizationData["sameAs"] = array_values($sameAs);
        }

        return json_encode(
            $organizationData,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }

    private function createOrganizationDataOfArticle($scientificPage): string
    {
        $links = $this->settingsRepository->find(1);
        $home = $this->homeRepository->find(1);

        if (!$links || !$home) {
            throw new HttpException(404, "La ressource demandée n'a pas été trouvée");
        }

        $logo = $_ENV['SITE_URL'] . "/custom-bo/logo.png";
        $url = $_ENV['SITE_URL'];

        $articleData = [
            "@context" => "https://schema.org",
            "@type" => "MedicalWebPage",
            "headline" => $scientificPage['title'],
            "inLanguage" => "fr",
            "citation" => isset($scientificPage['citation']) ? strip_tags($scientificPage['citation']) : "",
            "datePublished" => $scientificPage['publishDate']
                ? $scientificPage['publishDate']->format('c')
                : null,
            "dateCreated" => $scientificPage['createdAt']
                ? $scientificPage['createdAt']->format('c')
                : null,
            "dateModified" => $scientificPage['updateAt']
                ? $scientificPage['updateAt']->format('c')
                : null,
            "lastReviewed" => $scientificPage['updateAt']
                ? $scientificPage['updateAt']->format('c')
                : null,
            "reviewedBy" => [
                "@type" => "Organization",
                "name" => "Infocancer - ARCAGY-GINECO"
            ],
            "specialty" => [
                "http://schema.org/Oncologic",
                "http://schema.org/Gynecologic"
            ],
            "medicalAudience" => [
                [
                    "@type" => "MedicalAudience",
                    "name" => "Patients"
                ],
                [
                    "@type" => "MedicalAudience",
                    "name" => "Clinicians"
                ]
            ],

            "publisher" => [
                "@type" => "Organization",
                "name" => "Infocancer - ARCAGY-GINECO",
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => $logo
                ]
            ],

            "mainEntityOfPage" => $url
        ];

        // supprimer les champs null
        $articleData = array_filter($articleData);

        return json_encode(
            $articleData,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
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

}
