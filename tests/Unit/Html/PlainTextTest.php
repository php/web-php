<?php

declare(strict_types=1);

namespace Html;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use phpweb\Html\PlainText;

#[CoversClass(PlainText::class)]
final class PlainTextTest extends TestCase
{
    #[DataProvider('provideFromHtml')]
    public function testFromHtml(string $html, string $expected): void
    {
        self::assertSame($expected, PlainText::fromHtml($html));
    }

    /** @return iterable<string, array{0: string, 1: string}> */
    public static function provideFromHtml(): iterable
    {
        yield 'empty' => ['', ''];
        yield 'plain text' => ['Just text', 'Just text'];
        yield 'entities' => ['<p>PHP&#8217;s team &amp; friends</p>', 'PHP’s team & friends'];
        yield 'adjacent paragraphs' => ['<p>First.</p><p>Second.</p>', 'First. Second.'];
        yield 'whitespace' => ["<div>\n  <p>Spread\n  out</p>\n</div>", 'Spread out'];
        yield 'inline element before punctuation' => ['<p>Read the <a href="/x">release notes</a>.</p>', 'Read the release notes.'];
        yield 'inline elements within a word' => ['<p><em>Re</em>written in <code>ext/</code>dom</p>', 'Rewritten in ext/dom'];
        yield 'superscript ordinal' => ['<p>On the 22<sup>nd</sup> of August</p>', 'On the 22nd of August'];
        yield 'list items' => ['<ul><li>One</li><li>Two</li></ul>', 'One Two'];
        yield 'line break' => ['<p>One<br>Two</p>', 'One Two'];
        yield 'table cells' => ['<table><tr><td>One</td><td>Two</td></tr></table>', 'One Two'];
        yield 'comments and scripts' => ['<p>Shown<!-- hidden --></p><script>hidden()</script><style>p {}</style>', 'Shown'];
        yield 'less-than in text' => ['<p>If $a < $b, then</p>', 'If $a < $b, then'];
        yield 'unclosed tags' => ['<p>One<p>Two', 'One Two'];
    }
}
