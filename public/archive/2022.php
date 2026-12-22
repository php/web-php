<?php

use phpweb\News\NewsHandler;

$_SERVER['BASE_PAGE'] = 'archive/2022.php';
require_once __DIR__ . '/../../include/prepend.inc';
news_archive_sidebar();
site_header("News Archive - 2022", [
    "sidebar" => $SIDEBAR_DATA,
    "sidebar_type" => "nav",
    "sidebar_label" => "Archives by year",
]);
?>

<p>
 Here are the most important news items we have published in 2022 on PHP.net.
</p>

<hr>

<?php

print_news((new NewsHandler())->getNewsByYear(2022), null, 500);
site_footer();
