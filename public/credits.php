<?php

$_SERVER['BASE_PAGE'] = 'credits.php';
require_once __DIR__ . '/../include/prepend.inc';

site_header("PHP Credits", ["current" => "community", 'css' => ['credits.css']]);

// credits.inc is generated from phpcredits(); its title is the page's own.
ob_start();
require __DIR__ . '/../include/credits.inc';
$credits = ob_get_clean();
if ($credits !== false) {
    echo preg_replace('~<h1>PHP Credits</h1>\n~', '', $credits, 1);
}

site_footer();
