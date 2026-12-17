<?php

declare(strict_types=1);

namespace phpweb\News;

use DateTimeImmutable;

use function array_column;
use function array_filter;
use function array_values;
use function html_entity_decode;
use function in_array;
use function is_array;
use function is_string;
use function parse_url;
use function preg_match;
use function preg_replace;
use function strtolower;
use function trim;

final class NewsHandler
{
    private const MAX_FRONT_PAGE_NEWS = 25;

    public function getLastestNews(): array|null
    {
        $news = $this->getPregeneratedNews();
        if (!isset($news[0])) {
            return null;
        }

        return $news[0];
    }

    /** @return list<array> */
    public function getFrontPageNews(): array
    {
        $frontPage = [];
        foreach ($this->getPregeneratedNews() as $entry) {
            foreach ($entry['category'] as $category) {
                if ($category['term'] !== 'frontpage') {
                    continue;
                }

                $frontPage[] = $entry;
                if (count($frontPage) >= self::MAX_FRONT_PAGE_NEWS) {
                    break 2;
                }
            }
        }

        return $frontPage;
    }

    /** @return list<array> */
    public function getConferences(): array
    {
        $conferences = [];
        foreach ($this->getPregeneratedNews() as $entry) {
            foreach ($entry['category'] as $category) {
                if ($category['term'] !== 'cfp' && $category['term'] !== 'conferences') {
                    continue;
                }

                $conferences[] = $entry;
                break;
            }
        }

        return $conferences;
    }

    /** @param array<array-key, mixed> $entry */
    public static function isSecurity(array $entry): bool
    {
        return in_array(Category::Security->value, array_column($entry['category'], 'term'), true);
    }

    /** @return list<array> */
    public function getNewsByYear(int $year): array
    {
        return array_values(array_filter(
            $this->getPregeneratedNews(),
            static fn (array $entry): bool => (int) (new DateTimeImmutable($entry['published']))->format('Y') === $year,
        ));
    }

    /** @return array<array-key, mixed>|null */
    public function getById(string $id): array|null
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}-\d+$/', $id) !== 1) {
            return null;
        }

        foreach ($this->getPregeneratedNews() as $entry) {
            if (self::permalinkId($entry) === $id) {
                return $entry;
            }
        }

        return null;
    }

    /** @param array<array-key, mixed> $entry */
    public static function idOf(array $entry): string
    {
        return (string) parse_url($entry['id'], PHP_URL_FRAGMENT);
    }

    /**
     * The title as it reads in the permalink, such as upcoming-critical-php-security-release.
     * Only there to read: the id alone says which entry a link is for.
     *
     * @param array<array-key, mixed> $entry
     */
    public static function slug(array $entry): string
    {
        $title = strtolower(html_entity_decode($entry['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return trim((string) preg_replace('/[^a-z0-9]+/', '-', $title), '-');
    }

    /**
     * The page of its own an entry is served at, such as
     * /archive/2026-12-16-1/upcoming-critical-php-security-release.
     *
     * @param array<array-key, mixed> $entry
     */
    public static function permalink(array $entry): string
    {
        $slug = self::slug($entry);

        return '/archive/' . self::permalinkId($entry) . ($slug === '' ? '' : '/' . $slug);
    }

    /**
     * Where an entry links outside php.net, such as a conference's own site;
     * null for an entry that links nowhere but php.net.
     *
     * @param array<array-key, mixed> $entry
     */
    public static function externalLink(array $entry): string|null
    {
        foreach ($entry['link'] ?? [] as $link) {
            if ($link['rel'] !== 'via') {
                continue;
            }

            $host = parse_url($link['href'], PHP_URL_HOST);

            return is_string($host) && !in_array($host, ['php.net', 'www.php.net'], true) ? $link['href'] : null;
        }

        return null;
    }

    public function getPregeneratedNews(): array
    {
        $NEWS_ENTRIES = null;
        include __DIR__ . '/../../public/include/pregen-news.inc';

        return is_array($NEWS_ENTRIES) ? $NEWS_ENTRIES : [];
    }

    /**
     * The id as it reads in the permalink: entries until 2021 have ids such as
     * id2021-11-12-1, which their anchors keep, but their permalinks do not.
     *
     * @param array<array-key, mixed> $entry
     */
    private static function permalinkId(array $entry): string
    {
        return (string) preg_replace('/^id/', '', self::idOf($entry));
    }
}
