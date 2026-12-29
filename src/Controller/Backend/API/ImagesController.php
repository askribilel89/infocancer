<?php

namespace App\Controller\Backend\API;

use App\Entity\ImagesPage;
use App\Repository\MediaPageRepository;
use App\Repository\ImagesPageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Contracts\Translation\TranslatorInterface;

class ImagesController extends AbstractController
{
    public function __construct(
        private ImagesPageRepository $icImagesRepository,
        private SerializerInterface $serializer,
        private EntityManagerInterface $em,
        private MediaPageRepository $icMediaRepository,
        private TranslatorInterface $translator,
    ) {
    }

    #[Route('/admin_5AIC/api/images', name: 'all_images', options: ['expose' => true])]
    public function getAllImages(): JsonResponse
    {
        $images = $this->icImagesRepository->findAll();
        $data = $this->serializer->normalize($images, 'json', ['groups' => ['serialization']]);

        return $this->json(['images' => $data]);
    }

    #[Route('/admin_5AIC/api/uploads/images', name: 'uplods_images')]
    public function upload(Request $request): JsonResponse
    {
        $uploadedFiles = $request->files->get('images');
        if (!$uploadedFiles) {
            return $this->json(['filePaths' => [], 'error' => 'Aucun fichier reçu'], 400);
        }

        $filePaths = [];
        $lastImage = null;

        foreach ($uploadedFiles as $uploadedFile) {
            $fileName = md5(uniqid()) . '.' . $uploadedFile->getClientOriginalExtension();
            $uploadedFile->move(
                $this->getParameter('images_directory'),
                $fileName
            );
            $image = new ImagesPage();
            $image->setUrl($fileName);
            $this->em->persist($image);
            $this->em->flush();
            $lastImage = $image;
            $filePaths[] = $this->getParameter('images_directory') . '/' . $fileName;
        }

        return $this->json([
            'filePaths' => $filePaths,
            'id' => $lastImage?->getId(),
            'url' => $lastImage?->getUrl(),
        ]);
    }

    #[Route('/admin_5AIC/api/image/detail', name: 'show_image', options: ['expose' => true])]
    public function getImage(Request $request): JsonResponse
    {
        $id = (int) $request->get('id');
        $image = $this->icImagesRepository->find($id);
        if (!$image) {
            return $this->json(['success' => false, 'message' => 'Image introuvable'], 404);
        }

        $data = $this->serializer->normalize($image, 'json', ['groups' => ['serialization']]);

        return $this->json([
            'success' => true,
            'image' => $data,
        ]);
    }

    #[Route('/admin_5AIC/api/image/update', name: 'update_image', options: ['expose' => true])]
    public function updateImag(Request $request): JsonResponse
    {
        $id = (int) $request->get('id');
        $name = $request->get('titre');
        $legende = $request->get('legende');
        $alt = $request->get('alt');
        $newFile = $request->files->get('url');
        $image = $this->icImagesRepository->find($id);
        if (!$image) {
            return $this->json(['success' => false, 'message' => 'Image introuvable'], 404);
        }

        $oldImage = $image->getUrl();

        if ($newFile) {
            $filesystem = new Filesystem();
            $filesystem->remove($this->getParameter('images_directory') . '/' . $oldImage);
            $fileName = md5(uniqid()) . '.' . $newFile->getClientOriginalExtension();
            $newFile->move(
                $this->getParameter('images_directory'),
                $fileName
            );
            $image->setUrl($fileName);
        }
        $image->setAlt($alt);
        $image->setName($name);
        $image->setLegende($legende);
        $this->em->persist($image);
        $this->em->flush();

        return $this->json([
            'success' => true,
            'image' => $image,
        ]);
    }

    /**
     * Remove image which haven't a relation with table MediaPage.
     * If has a relation, display a message alert.
     */
    #[Route('/admin_5AIC/api/image/delete', name: 'delete_image', options: ['expose' => true])]
    public function deleteImage(Request $request): JsonResponse
    {
        $id = (int) $request->get('id');
        $image = $this->icImagesRepository->find($id);
        if (!$image) {
            return $this->json(['success' => false, 'message' => 'Image introuvable'], 404);
        }

        $message = $this->translator->trans('msg_alert_exist_relatation_image_media');
        $existMedia = $this->icMediaRepository->findBy(['imageMedia' => $image->getUrl()]);
        if (empty($existMedia)) {
            $message = $this->translator->trans('msg_delete_image_success');
            $filesystem = new Filesystem();
            $filesystem->remove($this->getParameter('images_directory') . '/' . $image->getUrl());
            $this->em->remove($image);
            $this->em->flush();
        }

        return $this->json([
            'success' => true,
            'image' => $message,
        ]);
    }
}
