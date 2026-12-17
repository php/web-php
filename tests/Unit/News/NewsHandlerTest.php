<?php

declare(strict_types=1);

namespace News;

use DateTimeImmutable;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use phpweb\News\NewsHandler;

#[CoversClass(NewsHandler::class)]
final class NewsHandlerTest extends TestCase
{
    public function testGetLastestNews(): void
    {
        $newsHandler = new NewsHandler();
        $news = $newsHandler->getPregeneratedNews();
        self::assertArrayHasKey(0, $news);
        self::assertSame($news[0], $newsHandler->getLastestNews());
    }

    public function testGetConferences(): void
    {
        $conferences = (new NewsHandler())->getConferences();
        self::assertNotEmpty($conferences);
        foreach ($conferences as $conference) {
            $isConference = false;
            foreach ($conference['category'] as $category) {
                if ($category['term'] === 'cfp' || $category['term'] === 'conferences') {
                    $isConference = true;
                    break;
                }
            }

            self::assertTrue($isConference);
        }
    }

    public function testGetNewsByYear(): void
    {
        $news = (new NewsHandler())->getNewsByYear(2024);
        self::assertNotEmpty($news);
        foreach ($news as $entry) {
            self::assertSame('2024', (new DateTimeImmutable($entry['published']))->format('Y'));
        }
    }

    public function testGetById(): void
    {
        $newsHandler = new NewsHandler();
        $latest = $newsHandler->getLastestNews();
        self::assertNotNull($latest);

        $id = NewsHandler::idOf($latest);
        self::assertSame($latest, $newsHandler->getById($id));
        self::assertSame('/archive/' . $id . '/' . NewsHandler::slug($latest), NewsHandler::permalink($latest));
    }

    #[DataProvider('provideTitleAndSlug')]
    public function testSlug(string $title, string $slug): void
    {
        self::assertSame($slug, NewsHandler::slug(['title' => $title]));
    }

    /** @return \Generator<string, array{0: string, 1: string}> */
    public static function provideTitleAndSlug(): \Generator
    {
        yield 'punctuation' => ['PHP 8.5.0 Released!', 'php-8-5-0-released'];
        yield 'html entity' => ['PHP.RUHR 2020 - Web Development &amp; Digital Commerce', 'php-ruhr-2020-web-development-digital-commerce'];
        yield 'non-ascii dash' => ['Dutch PHP Conference 2020 – Online Edition', 'dutch-php-conference-2020-online-edition'];
        yield 'nothing left' => ['日本語', ''];
    }

    public function testPermalinkWithoutSlug(): void
    {
        self::assertSame('/archive/2026-01-01-1', NewsHandler::permalink([
            'id' => 'https://www.php.net/archive/2026.php#2026-01-01-1',
            'title' => '日本語',
        ]));
    }

    public function testPermalinkOfAnEntryWithAnOldId(): void
    {
        self::assertSame('/archive/2021-11-12-1/phpcon', NewsHandler::permalink([
            'id' => 'https://www.php.net/archive/2021.php#id2021-11-12-1',
            'title' => 'PHPCon',
        ]));
    }

    #[DataProvider('provideUnknownOrMalformedId')]
    public function testGetByIdReturnsNullForUnknownOrMalformedId(string $id): void
    {
        self::assertNull((new NewsHandler())->getById($id));
    }

    /** @return \Generator<string, array{0: string}> */
    public static function provideUnknownOrMalformedId(): \Generator
    {
        yield 'unknown' => ['1990-01-01-1'];
        yield 'path' => ['../2026-11-27-1'];
        yield 'trailing characters' => ['2026-11-27-1x'];
        yield 'empty' => [''];
    }

    #[DataProvider('provideViaAndExternalLink')]
    public function testExternalLink(string $via, ?string $externalLink): void
    {
        self::assertSame($externalLink, NewsHandler::externalLink(['link' => [
            ['href' => 'https://www.php.net/index.php#2026-01-01-1', 'rel' => 'alternate', 'type' => 'text/html'],
            ['href' => $via, 'rel' => 'via', 'type' => 'text/html'],
        ]]));
    }

    /** @return \Generator<string, array{0: string, 1: ?string}> */
    public static function provideViaAndExternalLink(): \Generator
    {
        yield 'conference site' => ['https://laracon.eu/', 'https://laracon.eu/'];
        yield 'archive' => ['https://www.php.net/archive/2026.php#2026-01-01-1', null];
        yield 'old archive' => ['http://php.net/archive/2016.php#id2016-01-01-1', null];
    }

    public function testExternalLinkWithoutVia(): void
    {
        self::assertNull(NewsHandler::externalLink(['link' => []]));
    }

    public function testIsSecurity(): void
    {
        self::assertTrue(NewsHandler::isSecurity(['category' => [
            ['term' => 'frontpage', 'label' => 'PHP.net frontpage news'],
            ['term' => 'security', 'label' => 'Security notice'],
        ]]));
        self::assertFalse(NewsHandler::isSecurity(['category' => [
            ['term' => 'frontpage', 'label' => 'PHP.net frontpage news'],
            ['term' => 'releases', 'label' => 'New PHP release'],
        ]]));
    }

    public function testGetFrontPageNews(): void
    {
        $frontPage = (new NewsHandler())->getFrontPageNews();
        self::assertCount(25, $frontPage);
        foreach ($frontPage as $news) {
            self::assertContains(['term' => 'frontpage', 'label' => 'PHP.net frontpage news'], $news['category']);
        }
    }
}
