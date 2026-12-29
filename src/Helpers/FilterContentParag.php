<?php

namespace App\Helpers;

use Symfony\Component\DomCrawler\Crawler;

class FilterContentParag
{
    CONST TAGS_TO_REMOVE  = ['img', 'table',  'a', 'button', 'video', 'iframe', 'source', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
    function getParagraphsWithoutImages($html)
    {
        // Create a new DOMCrawler instance
        $crawler = new Crawler($html);

        // Filter <p> tags without <img> tags inside them
        $paragraphs = $crawler->filter('p')->each(function (Crawler $node, $i) {
            // Check if the <p> tag contains any <img> tags
            if (!$node->filter('img')->count()) {
                return $node->html();
            }
        });

        // Remove null values from the array
        $paragraphs = array_filter($paragraphs);

        return array_values($paragraphs);
    }

    function removeImgTags($html)
    {
        
        $crawler = new Crawler($html);
        foreach (self::TAGS_TO_REMOVE as $tag) {
            $tags = $crawler->filter($tag);
            foreach ($tags as $tagElement) {
                $tagElement->parentNode->removeChild($tagElement);
            }
        }
        $modifiedHtml = $crawler->html();
        return $modifiedHtml . PHP_EOL;
    }

    function removeEmptyPTags($html)
    {
        // Create a new DOMCrawler instance
        $crawler = new Crawler($html);

        // Filter and remove empty <p> tags
        $crawler->filter('p:empty')->each(function (Crawler $node) {
            $node->getNode(0)->parentNode->removeChild($node->getNode(0));
        });

        // Get the modified HTML after removing empty <p> tags
        $modifiedHtml = $crawler->filter('div')->html();

        return $modifiedHtml;
    }

    public function  removeTagsAndEmptyPTags($html) {
        $crawler = new Crawler($html);
        foreach (self::TAGS_TO_REMOVE as $tag) {
            $crawler->filter($tag)->each(function (Crawler $node) {
                $node->getNode(0)->parentNode->removeChild($node->getNode(0));
            });
        }

        $crawler->filter('p:empty')->each(function (Crawler $node) {
            $node->getNode(0)->parentNode->removeChild($node->getNode(0));
        });
        $modifiedHtml = $crawler->filter('body')->html();

        return $modifiedHtml . PHP_EOL;
    }

    public function stripTags($contentHtml)
    {
        return strip_tags($contentHtml);
    }
}
