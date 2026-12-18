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
use function mb_strimwidth;
use function parse_url;
use function preg_replace;
use function str_replace;
use function strip_tags;
use function transliterator_transliterate;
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

    /** @return array<array-key, mixed>|null */
    public function getById(string $id): array|null
    {
        foreach ($this->getPregeneratedNews() as $entry) {
            if (self::permalinkIdOf($entry) === $id) {
                return $entry;
            }
        }

        return null;
    }

    /**
     * The entry's permanent id, e.g. "2026-12-16-1": its file name in public/archive/entries/,
     * and the fragment of its Atom id. Entries up to late 2021 have an "id" prefix
     * ("id2020-01-17-1"), which is kept here since it is also their archive anchor.
     *
     * @param array<array-key, mixed> $entry
     */
    public static function idOf(array $entry): string
    {
        return (string) parse_url($entry['id'], PHP_URL_FRAGMENT);
    }

    /**
     * The id used in the entry's permalink: its id without the old "id" prefix, e.g. "2020-01-17-1".
     *
     * @param array<array-key, mixed> $entry
     */
    public static function permalinkIdOf(array $entry): string
    {
        return (string) preg_replace('/^id(?=\d)/', '', self::idOf($entry));
    }

    /**
     * @param array<array-key, mixed> $entry
     *
     * @return non-empty-string
     */
    public static function permalink(array $entry): string
    {
        return self::permalinkFor(self::permalinkIdOf($entry), $entry['title']);
    }

    /**
     * The site-relative permalink, e.g. "/news/2026-12-16-1/upcoming-critical-php-security-release".
     * The id alone identifies the entry; titles repeat, so the slug is only there to be readable.
     *
     * @return non-empty-string
     */
    public static function permalinkFor(string $id, string $title): string
    {
        return '/news/' . $id . '/' . self::slug($title);
    }

    public static function slug(string $title): string
    {
        $title = html_entity_decode(strip_tags($title), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $title = (string) transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $title);

        return trim((string) preg_replace('/[^a-z0-9]+/', '-', $title), '-');
    }

    /**
     * The entry's content truncated to at most 200 characters of plain text.
     * Un-escaped, entities decoded.
     *
     * @param array<array-key, mixed> $entry
     */
    public static function summary(array $entry): string
    {
        // Add a space before each tag to ensure adjacent words are kept apart
        // after we strip the tags
        $text = strip_tags(str_replace('<', ' <', $entry['content']));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return mb_strimwidth($text, 0, 200, '…', 'UTF-8');
    }

    /** @return list<array> */
    public function getNewsByYear(int $year): array
    {
        return array_values(array_filter(
            $this->getPregeneratedNews(),
            static fn (array $entry): bool => (int) (new DateTimeImmutable($entry['published']))->format('Y') === $year,
        ));
    }

    public function getPregeneratedNews(): array
    {
        $NEWS_ENTRIES = null;
        include __DIR__ . '/../../public/include/pregen-news.inc';

        return is_array($NEWS_ENTRIES) ? $NEWS_ENTRIES : [];
    }
}
