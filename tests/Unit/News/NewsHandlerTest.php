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
        $entry = $newsHandler->getPregeneratedNews()[1];

        self::assertSame($entry, $newsHandler->getById(NewsHandler::idOf($entry)));
        self::assertNull($newsHandler->getById('id2020-01-17-1'));
        self::assertSame('id2020-01-17-1', NewsHandler::idOf((array) $newsHandler->getById('2020-01-17-1')));
        self::assertNull($newsHandler->getById('1970-01-01-1'));
    }

    public function testIdOf(): void
    {
        self::assertSame('2026-12-16-1', NewsHandler::idOf(['id' => 'https://www.php.net/archive/2026.php#2026-12-16-1']));
        self::assertSame('id2020-01-17-1', NewsHandler::idOf(['id' => 'http://php.net/archive/2020.php#id2020-01-17-1']));
    }

    public function testPermalinkIdOf(): void
    {
        self::assertSame('2026-12-16-1', NewsHandler::permalinkIdOf(['id' => 'https://www.php.net/archive/2026.php#2026-12-16-1']));
        self::assertSame('2020-01-17-1', NewsHandler::permalinkIdOf(['id' => 'http://php.net/archive/2020.php#id2020-01-17-1']));
    }

    public function testPermalink(): void
    {
        self::assertSame('/news/2026-12-16-1/upcoming-critical-php-security-release', NewsHandler::permalink([
            'id' => 'https://www.php.net/archive/2026.php#2026-12-16-1',
            'title' => 'Upcoming Critical PHP Security Release',
        ]));
        self::assertSame('/news/2020-01-17-1/sunshinephp-2020', NewsHandler::permalink([
            'id' => 'http://php.net/archive/2020.php#id2020-01-17-1',
            'title' => 'SunshinePHP 2020',
        ]));
    }

    #[DataProvider('provideSlug')]
    public function testSlug(string $title, string $expected): void
    {
        self::assertSame($expected, NewsHandler::slug($title));
    }

    /** @return iterable<string, array{0: string, 1: string}> */
    public static function provideSlug(): iterable
    {
        yield 'release' => ['PHP 8.2.37, PHP 8.3.38, and PHP 8.6.1. Released!', 'php-8-2-37-php-8-3-38-and-php-8-6-1-released'];
        yield 'entities' => ['ConFoo Vancouver &amp; Montreal', 'confoo-vancouver-montreal'];
        yield 'brackets and dashes' => ['php[tek] 2017 — Call for Speakers', 'php-tek-2017-call-for-speakers'];
        yield 'accents' => ['SymfonyLive São Paulo 2019', 'symfonylive-sao-paulo-2019'];
        yield 'dotted capital I' => ['PHPKonf İstanbul PHP Conference 2015', 'phpkonf-istanbul-php-conference-2015'];
        yield 'polish' => ['PHPCon Poland 2026 – Szczyrk, Łódź', 'phpcon-poland-2026-szczyrk-lodz'];
        yield 'cyrillic' => ['Pyh.conf’25: конференция', 'pyh-conf-25-konferencia'];
        yield 'curly apostrophe' => ['ConFoo: THE conference you don’t want to miss!', 'confoo-the-conference-you-don-t-want-to-miss'];
    }

    #[DataProvider('provideSummary')]
    public function testSummary(string $content, string $expected): void
    {
        self::assertSame($expected, NewsHandler::summary(['content' => $content]));
    }

    /** @return iterable<string, array{0: string, 1: string}> */
    public static function provideSummary(): iterable
    {
        yield 'entities' => ['<p>PHP&#8217;s team &amp; friends</p>', 'PHP’s team & friends'];
        yield 'adjacent elements' => ['<p>First.</p><p>Second.</p>', 'First. Second.'];
        yield 'whitespace' => ["<div>\n  <p>Spread\n  out</p>\n</div>", 'Spread out'];
        yield 'long' => ['<p>' . str_repeat('a', 250) . '</p>', str_repeat('a', 199) . '…'];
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
