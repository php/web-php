<?php

use phpweb\News\NewsHandler;

$_SERVER['BASE_PAGE'] = 'archive/2026.php';
require_once __DIR__ . '/../../include/prepend.inc';
news_archive_sidebar();
$news = (new NewsHandler())->getNewsByYear(2026);

site_header("News Archive - 2026", [
    'cache' => news_archive_last_modified($news, __FILE__),
    'cache_control' => 15 * 60,
    'sidebar' => $SIDEBAR_DATA,
    'sidebar_type' => 'nav',
    'sidebar_label' => 'Archives by year',
]);
?>

<p>
 Here are the most important news items we have published in 2026 on PHP.net.
</p>

<hr>

<?php

print_news($news, null, 500);
site_footer();
