<?php

use phpweb\I18n\Languages;
use phpweb\ProjectGlobals;

$lang = $_GET["lang"] ?? "en";

require_once __DIR__ . '/../../include/prepend.inc';
if (!isset(Languages::ACTIVE_ONLINE_LANGUAGES[$lang])) {
    header("Location: http://php.net");
}

$combinedIndex = ProjectGlobals::getPublicRoot() . "/manual/$lang/search-combined.json";

// The third-party extensions manual (php/doc-extensions) is English only and
// has its own index, which is added to the index of every language.
$extensionsIndex = ProjectGlobals::getPublicRoot() . "/manual/extensions/search-combined.json";
$hasExtensionsIndex = is_file($extensionsIndex);

$timestamp = max(filemtime($combinedIndex), $hasExtensionsIndex ? filemtime($extensionsIndex) : 0);
$tsstring = gmdate("D, d M Y H:i:s ", $timestamp) . "GMT";

if (isset($_SERVER["HTTP_IF_MODIFIED_SINCE"]) &&
    ($_SERVER["HTTP_IF_MODIFIED_SINCE"] == $tsstring)) {
    header("HTTP/1.1 304 Not Modified");
    exit;
}

header("Last-Modified: " . $tsstring);
header('Cache-Control: public, max-age=86400, s-maxage=10800'); // client 1 day, server 3 hours
header("Content-Type: application/javascript");

$index = file_get_contents($combinedIndex);
$extensions = $hasExtensionsIndex ? file_get_contents($extensionsIndex) : false;

$items = $index !== false ? json_decode($index, true) : null;
$extensionItems = $extensions !== false ? json_decode($extensions, true) : null;

// Add the extensions pages to the language index.
if (is_array($items) && is_array($extensionItems)) {
    // Ids of the pages the language manual already has, as array keys.
    $languagePageIds = array_column($items, null, 'id');

    foreach ($extensionItems as $item) {
        // Skip pages the language manual has too, so they do not show up twice.
        if (!isset($item['id']) || isset($languagePageIds[$item['id']])) {
            continue;
        }

        $item['manual'] = 'extensions';
        $items[] = $item;
    }

    $index = json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

echo $index;
