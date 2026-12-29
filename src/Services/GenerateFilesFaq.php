<?php

namespace App\Services;

use Symfony\Component\Filesystem\Filesystem;
use App\Repository\PageRepository;

class GenerateFilesFaq
{
    public function generateFilesFromMenus(array $menus, PageRepository $repo, string $outputDir, Filesystem $filesystem, $localisation = false): void
    {
        if (!$filesystem->exists($outputDir)) {
            $filesystem->mkdir($outputDir, 0755);
        }

        $tree = [];
        foreach ($menus as $menu) {
            $tree[] = [
                'Page' => $menu->getLibelle(),
                'id' => $menu->getId(),
                'Paragraphes' => $this->formatParagraphes($menu->getParagraphes()),
                'children' => $this->childrenTree($repo, $menu),
            ];
        }

        $this->generateTextFilesFromTree($tree, $outputDir);
    }

    private function childrenTree(PageRepository $repo, $menu): array
    {
        $children = $repo->findBy(['parentId' => $menu->getId(), 'online' => 1], ['libelle' => 'ASC']);

        $tree = [];

        foreach ($children as $child) {
            $tree[] = [
                'Page' => $child->getLibelle(),
                'Paragraphes' => $this->formatParagraphes($child->getParagraphes()),
                'children' => $this->childrenTree($repo, $child),
            ];
        }

        return $tree;
    }

    private function formatParagraphes($paragraphes): array
    {
        $result = [];

        $paragraphesArray = $paragraphes->toArray();

        $lastKey = count($paragraphesArray) - 1;

        foreach ($paragraphesArray as $key => $p) {
            $titre = strtolower($p->getTitle());

            if ($key === $lastKey && ($titre === 'mise à jour' || $titre === 'mise à jour ou relu')) {
                continue;
            }

            $result[] = [
                'titre' => $this->clearTexte($p->getTitle()),
                'texte' => $this->clearTexte($p->getText()),
            ];
        }

        return $result;
    }
    private function clearTexte($string)
    {
        $texteHTML = strip_tags($string);
        $texte = html_entity_decode($texteHTML, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texte = preg_replace('/\.{2,}/', '', $texte);
        $texte = preg_replace('/\s+/', ' ', $texte);
        $texte = trim($texte);
        return $texte;
    }

    private function generateTextFilesFromTree(array $tree, string $outputDir): void
    {
        $filesystem = new Filesystem();
        foreach ($tree as $node) {
            $filename = $outputDir . '/' . $node['id'] . '.txt';

            $allParagraphes = $this->collectAllParagraphes($node);

            $content = '';
            foreach ($allParagraphes as $paragraphe) {
                $content .= $paragraphe['titre'] . "\n";
                $content .= $paragraphe['texte'] . "\n\n";
            }

            $filesystem->dumpFile($filename, $content);
        }
    }

    private function collectAllParagraphes(array $node): array
    {
        $all = $node['Paragraphes'];

        foreach ($node['children'] as $child) {
            $all = array_merge($all, $this->collectAllParagraphes($child));
        }

        return $all;
    }
}