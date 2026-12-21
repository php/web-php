<?php

declare(strict_types=1);

namespace phpweb\Html;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;

use function in_array;
use function preg_replace;
use function trim;

/**
 * Turns HTML into plain text, for places that need text rather than markup.
 * 
 * Unlike strip_tags, adds spaces between visually-distinct elements like list items.
 */
final class PlainText
{
    /** Elements that start a new line, so their text needs a space around it. */
    private const BLOCK_ELEMENTS = [
        'address', 'article', 'aside', 'blockquote', 'br', 'dd', 'div', 'dl', 'dt',
        'figcaption', 'figure', 'footer', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'header',
        'hr', 'li', 'ol', 'p', 'pre', 'section', 'table', 'td', 'th', 'tr', 'ul',
    ];

    private const SKIPPED_ELEMENTS = ['script', 'style', 'template'];

    /**
     * Get the human-readable plain text of an HTML fragment, all on one line with
     * entities decoded, whitespace collapsed, and the content of block elements
     * kept apart by one space.
     */
    public static function fromHtml(string $html): string
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', self::textOf($document->body)));
    }

    private static function textOf(Node $node): string
    {
        $text = '';
        foreach ($node->childNodes as $child) {
            if ($child instanceof Text) {
                $text .= $child->data;
            } elseif ($child instanceof Element && !in_array($child->localName, self::SKIPPED_ELEMENTS, true)) {
                $childText = self::textOf($child);
                $text .= in_array($child->localName, self::BLOCK_ELEMENTS, true) ? " {$childText} " : $childText;
            }
        }

        return $text;
    }
}
