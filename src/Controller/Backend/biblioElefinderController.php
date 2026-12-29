<?php

namespace App\Controller\Backend;

use elFinder;
use elFinderConnector;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class biblioElefinderController extends AbstractController
{
    public function __construct(
        #[Autowire(param: 'images_directory')]
        private readonly string $imagesDirectory,
    ) {
    }

    #[Route('/admin_5AIC/biblio/', name: 'biblio_elfinder')]
    public function indexElfinder()
    {
        return $this->render('Admin/BiblioImages/index.html.twig');
    }

    #[Route('/efconnect-custom', name: 'elfinder_connector', options: ['expose' => true])]
    public function connector(Request $request)
    {
        $opts = [
            'roots' => [
                [
                    'driver' => 'LocalFileSystem',
                    'path' => $this->imagesDirectory,
                    'URL' => $request->getSchemeAndHttpHost() . '/uploads/images/',
                    'accessControl' => [$this, 'access'],
                    'uploadAllow' => [
                        'image/png', 'image/jpg', 'image/jpeg', 'image/gif', 'image/webp',
                        'application/pdf',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'audio/mpeg', 'text/csv', 'text/plain', 'video/mp4', 'video/webm',
                    ],
                    'uploadDeny' => ['all'],
                    'uploadMaxSize' => '5M',
                ],
            ],
        ];

        $connector = new elFinderConnector(new elFinder($opts));
        $connector->run();
    }

    public function access($attr, $path, $data, $volume, $isDir = null, $relpath = null)
    {
        // Ne pas retourner true systématiquement : cela marque tous les fichiers comme "hidden".
        if (str_starts_with(basename($path), '.')) {
            return !in_array($attr, ['read', 'write'], true);
        }

        return null;
    }
}
