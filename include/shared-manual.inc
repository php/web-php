<?php

/*

 This file is included directly on all manual pages,
 and therefore is the entering point for all manual pages
 to the website function collection. These functions display
 the manual pages with headers and navigation.

 The $PGI global variable is used to store all page related
 information, including HTTP header related data.

*/

// Ensure that our environment is set up
include_once __DIR__ . '/prepend.inc';

// Set variable defaults
$PGI = [];

// =============================================================================
// User note display functions
// =============================================================================

use phpweb\I18n\Languages;
use phpweb\ProjectGlobals;
use phpweb\UserNotes\Sorter;
use phpweb\UserNotes\UserNote;

/**
 * Print out all user notes for this manual page
 *
 * @param array<string, UserNote> $notes
 */
function manual_notes($notes):void {
    global $LANG;

    $sorter = new Sorter();
    $sorter->sort($notes);

    $disabled = autogen('notes_disabled', $LANG);

    $num_notes = count($notes);
    $noteCountHtml = '';
    if ($num_notes) {
        $noteCountHtml = "<span class=\"count\">$num_notes note" . ($num_notes == 1 ? '' : 's') . "</span>";
    }

    $userContributedNotes = autogen('user_contributed_notes', $LANG);

    if ($num_notes === 0) {
        $noUserContributedNotes = autogen('no_user_notes', $LANG);
        echo <<<END_USERNOTE_HEADER
<section id="usernotes">
 <div class="head">
  <h3 class="title">$userContributedNotes</h3>
 </div>
 <div class="note">$noUserContributedNotes</div>
END_USERNOTE_HEADER;
    } else {
        echo <<<END_USERNOTE_HEADER
<section id="usernotes">
 <details class="usernotes-toggle">
  <summary class="head">
   <h3 class="title">$userContributedNotes {$noteCountHtml}</h3>
  </summary>
END_USERNOTE_HEADER;
        echo '<div id="allnotes">';
        foreach ($notes as $note) {
            manual_note_display($note);
        }
        echo "</div>\n";
        echo " </details>\n";
    }
    echo "<div class=\"foot\">$disabled</div>\n";
    echo "</section>";
}

/**
 * Get user notes from the appropriate text dump
 *
 * @return array<string, UserNote>
 */
function manual_notes_load(string $id): array
{
    $hash = substr(md5($id), 0, 16);
    $notes_file = ProjectGlobals::getBackendRoot() . "/notes/" .
                  substr($hash, 0, 2) . "/$hash";

    // Open the note file for reading and get the data (12KB)
    // ..if it exists
    if (!file_exists($notes_file)) {
        return [];
    }
    $notes = [];
    if ($fp = @fopen($notes_file, "r")) {
        while (!feof($fp)) {
            $line = chop(fgets($fp, 12288));
            if ($line == "") { continue; }
            @list($id, $sect, $rate, $ts, $user, $note, $up, $down) = explode("|", $line);
            $notes[$id] = new UserNote($id, $sect, $rate, $ts, $user, base64_decode($note, true), (int) $up, (int) $down);
        }
        fclose($fp);
    }
    return $notes;
}

// Print out one user note entry
function manual_note_display(UserNote $note, $voteOption = true): void
{
    if ($note->user) {
        $name = "\n  <strong class=\"user\"><em>" . htmlspecialchars($note->user) . "</em></strong>";
    } else {
        $name = "<strong class=\"user\"><em>Anonymous</em></strong>";
    }
    $name = ($note->id ? "\n  <a href=\"#{$note->id}\" class=\"name\">$name</a><a class=\"genanchor\" href=\"#{$note->id}\"> &para;</a>" : "\n  $name");

    // New date style will be relative time
    $date = new DateTime("@{$note->ts}");
    $datestr = relTime($date);
    $fdatestr = $date->format("Y-m-d h:i");
    $text = clean_note($note->text);

    // Calculate note rating by up/down votes
    $vote = $note->upvotes - $note->downvotes;
    $p = floor(($note->upvotes / (($note->upvotes + $note->downvotes) ?: 1)) * 100);
    $rate = !$p && !($note->upvotes + $note->downvotes) ? "no votes..." : "$p% like this...";

    // Vote User Notes Div
    if ($voteOption) {
        [$redir_filename] = $GLOBALS['PGI']['this'];
        if (substr($redir_filename, -4) == '.php') {
            $redir_filename = substr($redir_filename, 0, -4);
        }
        $rredir_filename = urlencode($redir_filename);
        $votediv = <<<VOTEDIV
  <div class="votes">
    <div id="Vu{$note->id}">
    <a href="/manual/vote-note.php?id={$note->id}&amp;page={$rredir_filename}&amp;vote=up" title="Vote up!" class="usernotes-voteu">up</a>
    </div>
    <div id="Vd{$note->id}">
    <a href="/manual/vote-note.php?id={$note->id}&amp;page={$rredir_filename}&amp;vote=down" title="Vote down!" class="usernotes-voted">down</a>
    </div>
    <div class="tally" id="V{$note->id}" title="{$rate}">
    {$vote}
    </div>
  </div>
VOTEDIV;
    } else {
        $votediv = null;
    }

    // If the viewer is logged in, show admin options
    if (isset($_COOKIE['IS_DEV']) && $note->id) {

        $admin = "\n  <span class=\"admin\">\n   " .

        make_popup_link(
            'https://main.php.net/manage/user-notes.php?action=edit+' . $note->id,
            '<img src="/images/notes-edit@2x.png" height="12" width="12" alt="edit note">',
            'admin',
            'scrollbars=yes,width=650,height=400',
        ) . "\n   " .

        make_popup_link(
            'https://main.php.net/manage/user-notes.php?action=reject+' . $note->id,
            '<img src="/images/notes-reject@2x.png" height="12" width="12" alt="reject note">',
            'admin',
            'scrollbars=no,width=300,height=200',
        ) . "\n   " .

        make_popup_link(
            'https://main.php.net/manage/user-notes.php?action=delete+' . $note->id,
            '<img src="/images/notes-delete@2x.png" height="12" width="12" alt="delete note">',
            'admin',
            'scrollbars=no,width=300,height=200',
        ) . "\n  </span>";

    } else {
        $admin = '';
    }

    echo <<<USER_NOTE_TEXT

  <div class="note" id="{$note->id}">{$votediv}{$name}{$admin}<div class="date" title="$fdatestr"><strong>{$datestr}</strong></div>
  <div class="text" id="Hcom{$note->id}">
{$text}
  </div>
 </div>
USER_NOTE_TEXT;

}

function manual_navigation_breadcrumbs(array $setup) {
    $menu = [];
    foreach (array_reverse($setup["parents"]) as $parent) {
        $menu[] = [
            "title" => $parent[1],
            "link" => $parent[0],
        ];
    }

    // The index manual page has no parent..
    if ($setup["up"][0]) {
        $last_item = [
            "title" => $setup["up"][1],
            "link" => $setup["up"][0],
        ];
        $menu[] = $last_item;
    }
    return $menu;
}

function manual_navigation_related(array $setup) {
    $siblings = [];
    foreach ($setup['toc'] as $entry) {
        $siblings[] = [
            "title" => manual_navigation_methodname($entry[1]),
            "link" => $entry[0],
            "current" => $setup["this"][0] == $entry[0],
        ];
    }

    return $siblings;
}

function manual_navigation_deprecated(array $setup) {
    $methods = [];
    foreach ((array)$setup['toc_deprecated'] as $entry) {
        $methods[] = [
            "title" => manual_navigation_methodname($entry[1]),
            "link" => $entry[0],
            "current" => $setup["this"][0] == $entry[0],
        ];
    }

    return $methods;
}

function manual_navigation_methodname($methodname) {
    // We strip out any class prefix here, we only want method names
    if (strpos($methodname, '::') !== false && strpos($methodname, ' ') === false) {
        $tmp = explode('::', $methodname);
        $methodname = $tmp[1];
    }

    // Add zero-width spaces to allow line-breaks at various characters
    return str_replace(['-', '_'], ['-&#8203;', '_&#8203;'], $methodname);
}

// Set up variables important for this page
// including HTTP header information
function manual_setup($setup): void {
    global $PGI, $MYSITE, $USERNOTES;

    if (!isset($setup["toc_deprecated"])) {
        $setup["toc_deprecated"] = [];
    }
    $PGI = $setup;
    // Set base href for this manual page
    // The third-party extensions manual (php/doc-extensions) is English only
    // and served from manual/extensions/, which is not a language.
    $isExtensionsManual = $setup['head'][1] === 'extensions';
    $base = 'manual/' . ($isExtensionsManual ? 'extensions' : (new Languages())->convert($setup['head'][1])) . "/";
    $_SERVER['BASE_PAGE'] = $base . $setup['this'][0];
    $_SERVER['BASE_HREF'] = $MYSITE . $_SERVER['BASE_PAGE'];

    $timestamps = [
        filemtime(ProjectGlobals::getPublicRoot() . "/" . $_SERVER["BASE_PAGE"]),
        filemtime(ProjectGlobals::getProjectRoot() . "/include/prepend.inc"),
        filemtime(ProjectGlobals::getPublicRoot() . "/styles/manual.css"),
        filemtime(ProjectGlobals::getPublicRoot() . "/js/manual.js"),
    ];

    // Load user note for this page
    $filename = $PGI['this'][0];

    // Drop file extension from the name
    if (substr($filename, -4) == '.php') {
        $filename = substr($filename, 0, -4);
    }
    $USERNOTES = manual_notes_load($filename);
    if ($USERNOTES) {
        $note = current($USERNOTES);
        $timestamps[] = $note->ts;
    }

    $lastmod = max($timestamps);

    $breadcrumbs = manual_navigation_breadcrumbs($setup);

    $config = [
        "current" => "docs",
        "css" => ["manual.css"],
        "js_files" => ["js/manual.js"],
        "breadcrumbs" => $breadcrumbs,
        "pager" => manual_navigation_pager($setup),
        // Manual pages start with their own title.
        "page_title" => false,
        "sidebar" => manual_navigation_sidebar($setup),
        "sidebar_type" => "nav",
        "sidebar_label" => $setup["up"][1] ?: "Contents",
        "language_switcher" => $isExtensionsManual ? [] : manual_language_switcher($setup["head"][1], $setup["this"][0]),
        "languages" => $isExtensionsManual ? [] : array_keys(Languages::ACTIVE_ONLINE_LANGUAGES),
        "meta-navigation" => [
            "contents" => $base . $setup["home"][0],
            "index" => $base . $setup["up"][0],
            "prev" => $base . $setup["prev"][0],
            "next" => $base . $setup["next"][0],
        ],
        "lang" => $setup["head"][1],
        "thispage" => $setup["this"][0],
        "cache" => $lastmod,
        'cache_control' => 5 * 60, // 5 minutes
        "description" => $setup["this"][2] ?? null,
    ];
    site_header($setup["this"][1] . " - Manual", $config);
}

/**
 * The manual's translations, for the site header's language switcher.
 *
 * @return list<array{name: string, url: string, selected: bool}>
 */
function manual_language_switcher(string $currentlang, string $currentpage): array {
    $languages = [];
    $selected = false;
    foreach (Languages::ACTIVE_ONLINE_LANGUAGES as $lang => $text) {
        $languages[] = [
            'name' => $text,
            'url' => '/manual/change.php?page=' . urlencode("$lang/$currentpage"),
            'selected' => $lang === $currentlang,
        ];
        $selected = $selected || $lang === $currentlang;
    }
    $languages[] = [
        'name' => 'Other',
        'url' => '/manual/change.php?page=help-translate.php',
        'selected' => !$selected,
    ];

    return $languages;
}

/**
 * The pages next to this one in the manual (and its deprecated ones), for the
 * sidebar.
 *
 * @param array<string, mixed> $setup
 */
function manual_navigation_sidebar(array $setup): string {
    $list = static function (array $items): string {
        $html = '';
        foreach ($items as $item) {
            $current = $item['current'] ? ' aria-current="page"' : '';
            // Let long namespaced names (Random\Engine\...) wrap after each separator.
            $title = str_replace('\\', '\\<wbr>', $item['title']);
            $html .= "      <li><a href=\"{$item['link']}\"{$current}>{$title}</a></li>\n";
        }
        return $html;
    };

    $related = manual_navigation_related($setup);
    if ($related === []) {
        return '';
    }

    $up = ($setup['up'][0] ?? false)
        ? "<a href=\"{$setup['up'][0]}\">{$setup['up'][1]}</a>"
        : 'Contents';
    $html = "<div class=\"panel\">\n  <div class=\"headline\">{$up}</div>\n  <div class=\"body\">\n    <ul>\n"
        . $list($related)
        . "    </ul>\n";

    // In the same panel, so one long list scrolls as a whole.
    $deprecated = manual_navigation_deprecated($setup);
    if ($deprecated) {
        $html .= "    <p class=\"page-sidebar-subhead\">Deprecated</p>\n    <ul>\n"
            . $list($deprecated)
            . "    </ul>\n";
    }

    return $html . "  </div>\n</div>\n";
}

/**
 * The previous and next pages of the manual, for the header.
 *
 * @param array<string, mixed> $setup
 * @return array<string, array{title: string, link: string}>
 */
function manual_navigation_pager(array $setup): array {
    $pager = [];
    foreach (['prev', 'next'] as $key) {
        if ($setup[$key][0] ?? false) {
            // Long names can wrap after "-" and "_", as in the sidebar.
            $title = str_replace(['-', '_'], ['-&#8203;', '_&#8203;'], $setup[$key][1]);
            $pager[$key] = ['title' => $title, 'link' => $setup[$key][0]];
        }
    }

    return $pager;
}

function manual_footer($setup): void {
    global $USERNOTES, $LANG;

    $id = substr($setup['this'][0], 0, -4);
    $repo = strtolower($setup["head"][1]); // pt_BR etc.

    $edit_url = "https://github.com/php/doc-{$repo}";
    // If the documentation source information is available (generated using
    // doc-base/configure.php and PhD) then try and make a source-specific URL.
    if (isset($setup['source'])) {
        $source_lang = $setup['source']['lang'];
        if ($source_lang === $repo || $source_lang === 'base') {
            // php/doc-extensions uses "main"; the other doc repositories are using "master".
            $branch = $source_lang === 'extensions' ? 'main' : 'master';
            $edit_url = "https://github.com/php/doc-{$source_lang}/blob/{$branch}/{$setup['source']['path']}";
        }
    }

    $lastUpdate = '';
    if (isset($setup["history"]['modified']) && $setup["history"]['modified'] !== "") {
        $modifiedDateTime = date_create($setup["history"]['modified']);
        if ($modifiedDateTime !== false) {
            $lastUpdate .= "Last updated on " . date_format($modifiedDateTime,"M d, Y (H:i T)");
            $lastUpdate .= (isset($setup["history"]['contributors'][0]) ? " by " . $setup["history"]['contributors'][0] : "") . ".";
        }
    }

    $contributors = '';
    if (isset($setup["history"]['contributors']) && count($setup["history"]['contributors']) > 0) {
        $contributors = '<a href="?contributors">All contributors.</a>';
    }

    $improveThisPage = autogen('improve_this_page', $LANG);
    $howToImproveThisPage = autogen('how_to_improve_this_page', $LANG);
    $contributionGuidlinesOnGithub = autogen('contribution_guidlines_on_github', $LANG);
    $submitPullRequest = autogen('submit_a_pull_request', $LANG);
    $reportBug = autogen('report_a_bug', $LANG);
    echo <<<CONTRIBUTE
    <div class="contribute">
      <h3 class="title" id="ImproveThisPage">$improveThisPage</h3>
      <div>
        $lastUpdate $contributors
      </div>
      <div class="edit-bug">
        <a href="https://github.com/php/doc-base/blob/master/README.md" title="$contributionGuidlinesOnGithub" target="_blank" rel="noopener noreferrer">$howToImproveThisPage</a>
        •
        <a href="{$edit_url}">$submitPullRequest</a>
        •
        <a href="https://github.com/php/doc-{$repo}/issues/new?body=From%20manual%20page:%20https:%2F%2Fphp.net%2F$id%0A%0A---">$reportBug</a>
      </div>
    </div>
CONTRIBUTE;

    manual_notes($USERNOTES);
    site_footer();
}

// This function takes a DateTime object and returns a formated string of the time difference relative to now
function relTime(DateTime $date) {
    $current = new DateTime();
    $diff = $current->diff($date);
    $units = ["year" => $diff->format("%y"),
        "month" => $diff->format("%m"),
        "day" => $diff->format("%d"),
        "hour" => $diff->format("%h"),
        "minute" => $diff->format("%i"),
        "second" => $diff->format("%s"),
    ];
    $out = "just now...";
    foreach ($units as $unit => $amount) {
        if (empty($amount)) {
            continue;
        }
        $out = $amount . " " . ($amount == 1 ? $unit : $unit . "s") . " ago";
        break;
    }
    return $out;
}

function contributors($setup) {
    if (!isset($_GET["contributors"])
        || !isset($setup["history"]["contributors"])
        || count($setup["history"]["contributors"]) < 1) {
        return;
    }

    $contributorList = "<li>" . implode("</li><li>", $setup["history"]["contributors"]) . "</li>";
    $title = $setup["this"][1];

    echo <<<CONTRIBUTORS
<div class="book">
  <h1 class="title">{$title}</h1>
  The following have authored commits that contributed to this page:
  <ul>
   $contributorList
  </ul>
</div>
CONTRIBUTORS;
    manual_footer($setup);
    exit;
}

function autogen(string $text, string $lang) {
    static $translations = [];

    $lang = ($lang === "") ? "en" : $lang;
    $lang = strtolower($lang);
    if (isset($translations[$lang])) {
        if (isset($translations[$lang][$text]) && $translations[$lang][$text] !== "") {
            return $translations[$lang][$text];
        }
        if ($lang !== "en") {
            // fall back to English if text is not defined for the given language
            return autogen($text, "en");
        }
        // we didn't find the English text either
        throw new \InvalidArgumentException("Cannot autogenerate text for '$text'");
    }

    $translationFile = __DIR__ . \DIRECTORY_SEPARATOR . "ui_translation" . \DIRECTORY_SEPARATOR . strtolower($lang) . ".ini";

    if (!\file_exists($translationFile)) {
        if ($lang !== "en") {
            // fall back to English if translation file is not found
            return autogen($text, "en");
        }
        // we didn't find the English file either
        throw new \Exception("Cannot find translation files");
    }

    $translations[$lang] = \parse_ini_file($translationFile);

    return autogen($text, $lang);
}
