<?php

/**
 * A single news entry at its permalink, /news/{id}/{slug}. Served by error.php, which sets $newsEntry.
 */

use phpweb\News\NewsHandler;

/** @var array<array-key, mixed> $newsEntry */
/** @var string $SIDEBAR_DATA set by news_archive_sidebar() */

$id = NewsHandler::idOf($newsEntry);
$year = substr($newsEntry['published'], 0, 4);
$_SERVER['BASE_PAGE'] = ltrim(NewsHandler::permalink($newsEntry), '/');

$description = trim((string) preg_replace('/\s+/', ' ', strip_tags($newsEntry['content'])));
news_archive_sidebar();
site_header(strip_tags($newsEntry['title']), [
    'description' => htmlspecialchars(mb_strimwidth($description, 0, 200, '…'), ENT_QUOTES, 'UTF-8'),
    'cache' => max(strtotime($newsEntry['updated']), (int) filemtime(__FILE__)),
    'cache_control' => 15 * 60,
]);
?>

<p><a href="/archive/<?= $year ?>.php#<?= $id ?>">&larr; Back to <?= $year ?> news archives</a></p>

<?php
echo news_article($newsEntry, standalone: true);

site_footer(['elephpants' => true, 'sidebar' => $SIDEBAR_DATA]);
