<?php

use phpweb\News\NewsHandler;

$_SERVER['BASE_PAGE'] = 'archive/2020.php';
require_once __DIR__ . '/../../include/prepend.inc';
news_archive_sidebar();
site_header("News Archive - 2020", [
    "sidebar" => $SIDEBAR_DATA,
    "sidebar_type" => "nav",
    "sidebar_label" => "Archives by year",
]);
?>

<p>
 Here are the most important news items we have published in 2020 on PHP.net.
</p>

<hr>

<?php

print_news((new NewsHandler())->getNewsByYear(2020), null, 500);

/* %s/<a href="\(.*\)"><img src="\/images\/news\/\(.*\)" alt="\(.*\)" width.*><\/a>/<?php news_image("\1", "\2", "\3"); ?>/g */
site_footer();
