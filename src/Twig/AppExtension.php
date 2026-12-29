<?php
// src/Twig/AppExtension.php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('html_entity_decode', [$this, 'htmlEntityDecode']),
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('is_mobile', [$this, 'isMobile']),
        ];
    }

    public function htmlEntityDecode(?string $value): string
    {
        return html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function isMobile(): bool
    {
        // Implement logic to detect if the user is on a mobile device
        // You might use libraries like Mobile Detect or implement your own logic

        // For example, using Mobile Detect library:
        // require_once '/path/to/Mobile_Detect.php';
        // $detect = new Mobile_Detect();
        // return $detect->isMobile();

        // For demonstration purposes, assuming a simple check for 'mobile' in the User-Agent
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return strpos($userAgent, 'Mobile') !== false;
    }
}
