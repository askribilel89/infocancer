<?php

namespace App\Services;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class ImagePathService
{
    public function __construct(
        #[Autowire('%env(SITE_URL)%')]
        private readonly string $siteUrl,
    ) {
    }

    public function getUploadsImagesUrl(): string
    {
        return rtrim($this->siteUrl, '/') . '/uploads/images';
    }

    public function getUploadsImagesUrlWithTrailingSlash(): string
    {
        return $this->getUploadsImagesUrl() . '/';
    }
}
