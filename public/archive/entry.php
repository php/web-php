<?php

/*
 One news entry on a page of its own, served by error.php at its permalink,
 such as /archive/2026-12-16-1/its-title. A link with another title after
 the id, or none, is sent on to the permalink.
*/

use phpweb\News\NewsHandler;

require_once __DIR__ . '/../../include/prepend.inc';
require_once __DIR__ . '/../../include/errors.inc';

$id = $_GET['id'] ?? null;
if (!is_string($id) || $id === '') {
    mirror_redirect('/archive/');
}

$entry = (new NewsHandler())->getById($id);
if ($entry === null) {
    error_404();
}

$permalink = NewsHandler::permalink($entry);
if (parse_url($_SERVER['STRIPPED_URI'], PHP_URL_PATH) !== $permalink) {
    status_header(301);
    mirror_redirect($permalink);
}

$year = substr($entry['published'], 0, 4);
$anchor = NewsHandler::idOf($entry);

// Some entries were changed after they were published; a few say they were
// updated before they were published, which is no change
$published = strtotime($entry['published']);
$modified = max($published, strtotime($entry['updated']));

$_SERVER['BASE_PAGE'] = ltrim($permalink, '/');
news_archive_sidebar();

$description = strip_tags(str_replace('<', ' <', $entry['content']));
$description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$description = trim(preg_replace('/\s+/u', ' ', $description));
if (mb_strlen($description, 'UTF-8') > 200) {
    $description = rtrim(mb_substr($description, 0, 199, 'UTF-8')) . '…';
}

site_header($entry['title'], [
    'cache' => $modified,
    'cache_control' => 15 * 60,
    'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
    'og' => [
        'og:type' => 'article',
        'og:title' => html_entity_decode($entry['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'og:url' => 'https://www.php.net' . $permalink,
        'article:published_time' => date(DATE_ATOM, $published),
    ] + ($modified > $published ? ['article:modified_time' => date(DATE_ATOM, $modified)] : []),
]);

print_news([$entry], null, 1);
?>

<p><a href="/archive/<?= $year ?>.php#<?= $anchor ?>">News Archive - <?= $year ?></a></p>

<?php
site_footer(['elephpants' => true, 'sidebar' => $GLOBALS['SIDEBAR_DATA']]);
