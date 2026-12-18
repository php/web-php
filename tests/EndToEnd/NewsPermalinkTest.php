<?php

declare(strict_types=1);

namespace phpweb\Test\EndToEnd;

use PHPUnit\Framework;
use phpweb\News\NewsHandler;

/**
 * News entries are served at /news/{id}/{slug} by error.php. SmokeTest treats
 * redirects as success, so it cannot tell a working permalink from one that
 * falls through to the search page.
 */
#[Framework\Attributes\CoversNothing]
final class NewsPermalinkTest extends Framework\TestCase
{
    public function testPermalinkServesEntry(): void
    {
        $entry = (new NewsHandler())->getPregeneratedNews()[0];

        $response = self::get(NewsHandler::permalink($entry));

        self::assertSame(200, $response['status']);
        self::assertStringContainsString($entry['title'], $response['body']);
    }

    public function testShortUrlIsTheId(): void
    {
        $entry = (new NewsHandler())->getPregeneratedNews()[0];

        $response = self::get(NewsHandler::permalink($entry));

        self::assertStringContainsString(
            '<link rel="shorturl" href="https://www.php.net/news/' . NewsHandler::permalinkIdOf($entry) . '">',
            $response['body'],
        );
    }

    /**
     * Entries up to late 2021 have an "id" prefix on their id, which the permalink drops.
     */
    public function testPermalinkServesEntryWithOldStyleId(): void
    {
        $entry = (new NewsHandler())->getById('2020-01-17-1');
        self::assertNotNull($entry);

        $response = self::get(NewsHandler::permalink($entry));

        self::assertSame(200, $response['status']);
        self::assertStringContainsString($entry['title'], $response['body']);
    }

    #[Framework\Attributes\DataProvider('provideNonCanonicalSuffix')]
    public function testNonCanonicalPathRedirectsToPermalink(string $suffix): void
    {
        $entry = (new NewsHandler())->getPregeneratedNews()[0];

        $response = self::get('/news/' . NewsHandler::permalinkIdOf($entry) . $suffix);

        self::assertSame(301, $response['status']);
        self::assertStringEndsWith(NewsHandler::permalink($entry), $response['location']);
    }

    /** @return iterable<string, array{0: string}> */
    public static function provideNonCanonicalSuffix(): iterable
    {
        yield 'no slug' => [''];
        yield 'trailing slash' => ['/'];
        yield 'outdated slug' => ['/an-old-title'];
    }

    public function testUnknownIdIsNotServed(): void
    {
        self::assertNotSame(200, self::get('/news/1970-01-01-1/nothing-here')['status']);
    }

    /**
     * @return array{status: int, location: string, body: string}
     */
    private static function get(string $path): array
    {
        $httpHost = getenv('HTTP_HOST');

        if (!is_string($httpHost)) {
            throw new \RuntimeException('Environment variable "HTTP_HOST" is not set.');
        }

        $handle = curl_init();

        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_URL => 'http://' . $httpHost . $path,
        ]);

        $body = curl_exec($handle);

        return [
            'status' => curl_getinfo($handle, CURLINFO_HTTP_CODE),
            'location' => (string) curl_getinfo($handle, CURLINFO_REDIRECT_URL),
            'body' => is_string($body) ? $body : '',
        ];
    }
}
