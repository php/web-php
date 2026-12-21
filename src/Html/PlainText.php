<?php

declare(strict_types=1);

namespace phpweb\Html;

use Dom\HTMLDocument;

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
    private const BLOCK_ELEMENTS = 'address, article, aside, blockquote, br, dd, div, dl, dt, '
        . 'figcaption, figure, footer, h1, h2, h3, h4, h5, h6, header, '
        . 'hr, li, ol, p, pre, section, table, td, th, tr, ul';

    private const SKIPPED_ELEMENTS = 'script, style, template';

    /**
     * Get the human-readable plain text of an HTML fragment, all on one line with
     * entities decoded, whitespace collapsed, and the content of block elements
     * kept apart by one space.
     */
    public static function fromHtml(string $html): string
    {
        $body = HTMLDocument::createFromString($html, LIBXML_NOERROR, 'UTF-8')->body;

        foreach ($body->querySelectorAll(self::SKIPPED_ELEMENTS) as $element) {
            $element->remove();
        }

        foreach ($body->querySelectorAll(self::BLOCK_ELEMENTS) as $element) {
            $element->before(' ');
            $element->after(' ');
        }

        return trim((string) preg_replace('/\s+/u', ' ', $body->textContent));
    }
}
