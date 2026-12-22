<?php

declare(strict_types=1);

namespace phpweb\Test\Unit;

use DOMDocument;
use DOMElement;
use DOMXPath;
use FilesystemIterator;
use PHPUnit\Framework;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * site_svg() inlines include/svg/*.svg into the page as-is, so anything in
 * those files runs with php.net's origin. Keep them to plain drawing markup.
 */
#[Framework\Attributes\CoversNothing]
final class SvgFilesTest extends Framework\TestCase
{
    private const ALLOWED_ELEMENTS = [
        'circle', 'clipPath', 'defs', 'desc', 'ellipse', 'g', 'line', 'linearGradient', 'mask',
        'path', 'polygon', 'polyline', 'radialGradient', 'rect', 'stop', 'svg', 'text', 'title', 'tspan',
    ];

    #[Framework\Attributes\DataProvider('provideSvgFile')]
    public function testSvgIsInlinable(string $path): void
    {
        $source = (string) file_get_contents($path);

        // site_svg() splices its attributes in right after the leading "<svg".
        self::assertStringStartsWith('<svg', trim($source), 'Must start with <svg> (no XML declaration or doctype).');

        $document = new DOMDocument();
        self::assertTrue($document->loadXML($source, LIBXML_NONET), 'Must be well-formed XML.');
        self::assertNull($document->doctype, 'Must not declare a doctype or entities.');
        self::assertSame(0.0, (new DOMXPath($document))->evaluate('count(//processing-instruction())'), 'Must not contain processing instructions.');

        foreach ($document->getElementsByTagName('*') as $element) {
            $this->assertElementIsSafe($element);
        }
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideSvgFile(): iterable
    {
        $root = __DIR__ . '/../../include/svg';
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if ($file->getExtension() === 'svg') {
                yield substr($file->getPathname(), strlen($root) + 1) => [$file->getPathname()];
            }
        }
    }

    private function assertElementIsSafe(DOMElement $element): void
    {
        self::assertContains($element->localName, self::ALLOWED_ELEMENTS, "<$element->localName> is not an allowed element.");

        foreach ($element->attributes ?? [] as $attribute) {
            $name = $attribute->nodeName;
            $value = $attribute->value;

            self::assertDoesNotMatchRegularExpression('/^on/i', $name, "<$element->localName $name> is an event handler.");

            if (preg_match('/(^|:)href$/i', $name)) {
                self::assertStringStartsWith('#', $value, "<$element->localName $name> must only link within the file.");
            }

            // Covers url() in presentation attributes and in style="".
            preg_match_all('/url\(\s*([\'"]?)(.*?)\1\s*\)/i', $value, $urls);
            foreach ($urls[2] as $url) {
                self::assertStringStartsWith('#', $url, "<$element->localName $name> must only reference ids within the file.");
            }

            self::assertDoesNotMatchRegularExpression('/javascript:|expression\(|@import/i', $value, "<$element->localName $name> contains script.");
        }
    }
}
