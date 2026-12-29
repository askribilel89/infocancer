<?php

namespace App\Services\OpenAi;

use Symfony\Component\DomCrawler\Crawler;

final class ArticleToMarkdown
{
    /**
     * @param array $paragraphes Liste d’objets paragraphe (avec getTitle() / getText())
     */
    public function build(array $paragraphes): string
    {
        $parts = [];

        foreach ($paragraphes as $p) {
            $titre = method_exists($p, 'getTitle') ? trim((string) $p->getTitle()) : '';
            $texte = method_exists($p, 'getText') ? (string) $p->getText() : ''; // HTML

            if ($titre !== '') {
                $parts[] = '## ' . $this->inlineText($titre);
            }

            $parts[] = $this->htmlToMarkdown($texte);
        }

        $md = trim(implode("\n\n", array_filter($parts)));

        // Bornage (sécurité / coûts)
        return mb_substr($md, 0, 120000);
    }

    /**
     * Texte “inline” sans balises, espaces normalisés.
     */
    private function inlineText(string $s): string
    {
        $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = strip_tags($s);

        return preg_replace('/\s+/', ' ', trim($s));
    }

    /**
     * Conversion HTML -> Markdown “maison” en gardant titres, listes, tableaux.
     */
    private function htmlToMarkdown(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $html = preg_replace('/&(?!#?[A-Za-z0-9]+;)/', '&amp;', $html) ?? $html;

        // On encapsule dans un conteneur racine
        $crawler = new Crawler('<div class="root">' . $html . '</div>');

        // 1) Supprimer scripts/styles
        foreach (['script', 'style'] as $sel) {
            foreach ($crawler->filter($sel) as $node) {
                /** @var \DOMNode $node */
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        // 2) <br> -> saut de ligne
        foreach ($crawler->filter('br') as $br) {
            /** @var \DOMElement $br */
            $parent = $br->parentNode;
            if (!$parent) {
                continue;
            }
            $doc = $br->ownerDocument ?: ($parent instanceof \DOMDocument ? $parent : $parent->ownerDocument);
            if (!$doc instanceof \DOMDocument) {
                continue;
            }
            $parent->replaceChild($doc->createTextNode("\n"), $br);
        }

        // 3) Listes : chaque <li> devient "- texte"
        //    IMPORTANT : on travaille sur chaque <li> directement,
        //    en utilisant son vrai parent → plus de DOMException "Not Found Error"
        $crawler->filter('li')->each(function (Crawler $liCrawler) {
            $liNode = $liCrawler->getNode(0);
            if (!$liNode instanceof \DOMElement) {
                return;
            }

            $parent = $liNode->parentNode;
            if (!$parent) {
                return;
            }

            $doc = $liNode->ownerDocument ?: ($parent instanceof \DOMDocument ? $parent : $parent->ownerDocument);
            if (!$doc instanceof \DOMDocument) {
                return;
            }

            $txt = preg_replace('/\s+/', ' ', trim($liNode->textContent ?? ''));
            if ($txt === '') {
                // On enlève juste le <li> vide
                $parent->removeChild($liNode);

                return;
            }

            $bulletTextNode = $doc->createTextNode('- ' . $txt . "\n");
            $parent->insertBefore($bulletTextNode, $liNode);
            $parent->removeChild($liNode);
        });

        // 4) Titres h1..h4 -> #, ##, ###, ####
        $crawler->filter('h1, h2, h3, h4')->each(function (Crawler $hCrawler) {
            $node = $hCrawler->getNode(0);
            if (!$node instanceof \DOMElement) {
                return;
            }

            $name = strtolower($node->nodeName);
            $prefixMap = [
                'h1' => '# ',
                'h2' => '## ',
                'h3' => '### ',
                'h4' => '#### ',
            ];
            $prefix = $prefixMap[$name] ?? '#### ';

            $text = preg_replace('/\s+/', ' ', trim($node->textContent ?? ''));
            $node->nodeValue = "\n" . $prefix . $text . "\n";
        });

        // 5) Tables -> Markdown
        $crawler->filter('table')->each(function (Crawler $tableCrawler) {
            $tableNode = $tableCrawler->getNode(0);
            if (!$tableNode instanceof \DOMElement) {
                return;
            }

            $parent = $tableNode->parentNode;
            if (!$parent) {
                return;
            }

            // Construire le Markdown à partir du tableau
            $md = $this->tableToMarkdown($tableCrawler);
            if ($md === '') {
                // Si rien, on supprime juste le tableau
                $parent->removeChild($tableNode);

                return;
            }

            $doc = $tableNode->ownerDocument ?: ($parent instanceof \DOMDocument ? $parent : $parent->ownerDocument);
            if (!$doc instanceof \DOMDocument) {
                return;
            }

            // Le 2e argument de createElement est parsé comme XML : un "&" brut (ex. "6 & 4 ans")
            // déclenche "unterminated entity reference". On injecte le texte via un nœud texte.
            $pre = $doc->createElement('pre');
            $pre->appendChild($doc->createTextNode("\n" . $md . "\n"));
            $parent->replaceChild($pre, $tableNode);
        });

        // 6) Récupérer le texte final depuis le conteneur .root
        $root = $crawler->filter('.root');
        if ($root->count() === 0) {
            return '';
        }

        $text = $root->text('', true);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Nettoyage des espaces / sauts de ligne
        $text = preg_replace('/[ \t]+\n/', "\n", $text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }

    /**
     * Conversion d’un <table> (Crawler) en tableau Markdown.
     */
    private function tableToMarkdown(Crawler $table): string
    {
        $rows = [];

        foreach ($table->filter('tr') as $tr) {
            /** @var \DOMElement $tr */
            $rowCells = [];
            $rowCrawler = new Crawler($tr);

            foreach ($rowCrawler->filter('th, td') as $cell) {
                /** @var \DOMElement $cell */
                $t = preg_replace('/\s+/', ' ', trim($cell->textContent ?? ''));
                $t = html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $t = str_replace('|', '\|', $t); // échapper les pipes

                $rowCells[] = $t;
            }

            if ($rowCells) {
                $rows[] = $rowCells;
            }
        }

        if (!$rows) {
            return '';
        }

        $colCount   = max(array_map('count', $rows));
        $hasHeader  = $table->filter('th')->count() > 0;
        $out        = [];

        // Ligne d’en-tête
        if ($hasHeader) {
            $header = array_pad($rows[0], $colCount, '');
            $out[]  = '| ' . implode(' | ', $header) . ' |';
            $out[]  = '| ' . implode(' | ', array_fill(0, $colCount, '---')) . ' |';

            $dataRows = array_slice($rows, 1);
        } else {
            $first    = array_pad($rows[0], $colCount, '');
            $out[]    = '| ' . implode(' | ', $first) . ' |';
            $out[]    = '| ' . implode(' | ', array_fill(0, $colCount, '---')) . ' |';

            $dataRows = array_slice($rows, 1);
        }

        foreach ($dataRows as $r) {
            $out[] = '| ' . implode(' | ', array_pad($r, $colCount, '')) . ' |';
        }

        return implode("\n", $out);
    }
}
