<?php

use phpweb\ProjectGlobals;

$_SERVER['BASE_PAGE'] = 'releases/index.php';
require_once __DIR__ . '/../../include/prepend.inc';
require_once ProjectGlobals::getProjectRoot() . '/include/branches.inc';

if (isset($_GET["serialize"]) || isset($_GET["json"])) {
    $RELEASES = $RELEASES + $OLDRELEASES;

    $machineReadable = [];

    $supportedVersions = [];
    foreach (get_active_branches(false) as $major => $releases) {
        $supportedVersions[$major] = array_keys($releases);
    }

    if (isset($_GET["version"])) {
        $versionArray = version_array($_GET["version"]);
        $ver = $versionArray[0];

        if (isset($RELEASES[$ver])) {
            $combinedReleases = array_replace_recursive($RELEASES, $OLDRELEASES);

            $max = (int) ($_GET['max'] ?? 1);
            if ($max == -1) {
                $max = PHP_INT_MAX;
            }

            $count = 0;
            foreach ($combinedReleases[$ver] as $version => $release) {
                if ($max <= $count) {
                    break;
                }

                if (compare_version($versionArray, $version) == 0) {
                    if (!isset($_GET['max'])) {
                        $release['supported_versions'] = $supportedVersions[$ver] ?? [];
                    }
                    $machineReadable[$version] = $release;
                    $count++;
                }
            }

            if (!isset($_GET['max']) && !empty($machineReadable)) {
                $version = key($machineReadable);
                $machineReadable = current($machineReadable);
                $machineReadable["version"] = $version;
            }
        }

        if (empty($machineReadable)) {
            $machineReadable = ["error" => "Unknown version"];
        }
    } else {
        foreach ($RELEASES as $major => $release) {
            $version = key($release);
            $r = current($release);
            $r["version"] = $version;
            $r['supported_versions'] = $supportedVersions[$major] ?? [];
            $machineReadable[$major] = $r;
        }
    }

    if (isset($_GET["serialize"])) {
        header_cacheable('text/plain', maxAge: 60 * 5); // 5 minutes
        echo serialize($machineReadable);
    } elseif (isset($_GET["json"])) {
        header_cacheable('application/json', maxAge: 60 * 5); // 5 minutes
        echo json_encode($machineReadable);
    }
    return;
}

// Switch between "every release", "still supported", "un-supported"
$view = $_GET['view'] ?? 'all';
if (!in_array($view, ['all', 'supported', 'unsupported'], true)) {
    $view = 'all';
}

$titles = [
    'all' => 'Releases',
    'supported' => 'Supported Branches',
    'unsupported' => 'Unsupported Historical Branches',
];

$SIDEBAR_DATA = '<div class="panel">
  <a class="headline" href="/supported-versions.php">Supported Versions</a>
  <div class="body">
    Check the <a href="/supported-versions.php">supported versions</a> page for
    more information on the support lifetime of each version of PHP.
  </div>
</div>

<div class="panel">
  <a class="headline" href="/eol.php">End of Life Dates</a>
  <div class="body">
    <p>The most recent branches to reach end of life status are:</p>
    <ul>' . recentEOLBranchesHTML() . '</ul>
  </div>
</div>

<p class="panel">
 <a href="/ChangeLog-8.php">PHP 8 ChangeLog</a>
</p>
<p class="panel">
 <a href="/ChangeLog-7.php">PHP 7 ChangeLog</a>
</p>
<p class="panel">
 <a href="/ChangeLog-5.php">PHP 5 ChangeLog</a>
</p>
<p class="panel">
 <a href="/ChangeLog-4.php">PHP 4 ChangeLog</a>
</p>

<div class="panel">
 <a href="https://museum.php.net/">PHP Museum</a>
</div>

<div class="panel">
  <div class="headline">Want a PHP serialized list of the PHP releases?</div>
  <div class="body">
    <ul>
      <li>Add <a href="?serialize">?serialize</a> to the url</li>
      <li>Only want PHP 5 releases? <a href="?serialize&amp;version=5">&amp;version=5</a></li>
      <li>The last 3? <a href="?serialize&amp;version=5&amp;max=3">&amp;max=3</a></li>
    </ul>
  </div>
</div>

<div class="panel">
  <div class="headline">Want a JSON list of the PHP releases?</div>
  <div class="body">
    <ul>
      <li>Add <a href="?json">?json</a> to the url</li>
      <li>Only want PHP 5 releases? <a href="?json&amp;version=5">&amp;version=5</a></li>
      <li>The last 3? <a href="?json&amp;version=5&amp;max=3">&amp;max=3</a></li>
    </ul>
  </div>
</div>
';

site_header($titles[$view], [
    'current' => 'downloads',
    'css' => '/styles/releases.css',
    'cache_control' => 60 * 60, // 60 minutes
    'sidebar' => $SIDEBAR_DATA,
]);

$viewLinks = [
    'all' => ['label' => 'All releases', 'href' => '/releases/'],
    'supported' => ['label' => 'Supported branches', 'href' => '/releases/?view=supported'],
    'unsupported' => ['label' => 'Unsupported historical branches', 'href' => '/releases/?view=unsupported'],
];

echo '<nav class="release-views" aria-label="Release views">';
foreach ($viewLinks as $key => $viewLink) {
    $isActive = $key === $view;
    printf(
        '<a class="release-view%s" href="%s"%s>%s</a>',
        $isActive ? ' is-active' : '',
        $viewLink['href'],
        $isActive ? ' aria-current="page"' : '',
        $viewLink['label'],
    );
}
echo "</nav>\n";

if ($view === 'supported') {
    echo "<p>
 These are all releases from PHP branches that are still
 <a href=\"/supported-versions.php\">actively supported</a>. You can find
 the current release of each branch on <a href=\"/downloads.php\">our
 downloads page</a>.
</p>\n";
} elseif ($view === 'unsupported') {
    echo "<p>
 We have collected all the official information and code available for
 past PHP releases. You can find more details on the current release
 on <a href=\"/downloads.php\">our downloads page</a>. Please note that
 <em>these releases are listed for archival purposes only, and
 they are no longer supported</em>.
</p>\n";
} else {
    echo "<p>
 We have collected all the official information and code available for
 PHP releases, both current and historical. You can find more details on
 the current release on <a href=\"/downloads.php\">our downloads page</a>.
 Please note that <em>releases from branches that have reached
 <a href=\"/eol.php\">end of life</a> are listed for archival purposes
 only, and they are no longer supported</em>.
</p>\n";
}

$active_majors = array_keys($RELEASES);
$latest = max($active_majors);
// Every major version (8, 7, 5, ...) from both lists, as ints, deduplicated, newest first
$majors = array_unique(array_map('intval', array_merge($active_majors, array_keys($OLDRELEASES))));
rsort($majors);

foreach ($majors as $major) {
    // $RELEASES holds the newest release of each active branch, which is not
    // repeated in $OLDRELEASES, so it goes first to keep newest-first order.
    $a = array_filter(
        ($RELEASES[$major] ?? []) + ($OLDRELEASES[$major] ?? []),
        static fn (string $ver): bool => $view === 'all'
            || ($view === 'supported') === is_supported_release($ver),
        ARRAY_FILTER_USE_KEY,
    );

    if ($a === []) {
        continue;
    }

    echo '<a id="v' . $major . '"></a>';
    if (!in_array($major, $active_majors, false)) {
        echo "\n<br>\n";
        echo "<p>Support for PHP $major has been <b style=\"color: red;\">discontinued</b> ";
        echo "since <b>" . current($a)['date'] . '</b>. ';
        echo "Please consider upgrading to $latest.</p>\n";
    }

    foreach ($a as $ver => $release) {
        mk_rel(
            $major,
            $ver,
            $release["date"],
            $release["announcement"] ?? false,
            $release["source"] ?? [],
            $release["windows"] ?? [],
            // Only current releases (from $RELEASES) lack this, and they aren't in the museum
            $release["museum"] ?? false,
        );
    }
}

site_footer();

function recentEOLBranchesHTML(): string {
    $eol = [];
    foreach (get_eol_branches() as $branches) {
        foreach ($branches as $branch => $detail) {
            $detail_date = $detail['date'];
            while (isset($eol[$detail_date])) $detail_date++;
            $eol[$detail_date] = sprintf('<li>%s: %s</li>', $branch, date('j M Y', $detail_date));
        }
    }
    krsort($eol);
    return implode('', array_slice($eol, 0, 2));
}

/**
 * Whether the branch a release belongs to is still supported (receiving bug
 * or security fixes). Branches with no known support dates count as unsupported.
 */
function is_supported_release(string $version): bool {
    static $states = [];

    $branch = version_number_to_branch($version);
    if ($branch === null) {
        return false;
    }

    $states[$branch] ??= get_branch_support_state($branch);

    return in_array($states[$branch], ['stable', 'security'], true);
}

/**
 * @param bool|array $announcement
 */
function mk_rel(int $major,
                string $ver,
                string $date,
                $announcement,
                array $source,
                array $windows,
                bool $museum): void {
    $id = ($pos = strpos($ver, " ")) ? substr($ver, 0, $pos) : $ver;

    // Link .0 releases to their branch's feature overview page, where one exists
    $heading = $id;
    if (preg_match('/^(\d+\.\d+)\.0$/', $id, $m) && is_file(__DIR__ . "/{$m[1]}/en.php")) {
        $heading = "<a href=\"/releases/{$m[1]}/en.php\">$id</a>";
    }

    printf("<a id=\"%s\"></a>\n<h2>%s</h2>\n<ul>\n <li>Released: %s</li>\n <li>Announcement: ",
           $id,
           $heading,
           $date);

    if ($announcement) {
        if (is_array($announcement)) {
            foreach ($announcement as $ann => $url) {
                echo "<a href=\"$url\">$ann</a> ";
            }
        } else {
            $url = str_replace(".", "_", $ver);
            echo "<a href=\"/releases/{$url}.php\">English</a>";
        }
    } else {
        echo "None";
    }
    echo "</li>\n";

    if ($major > 3) {
        echo " <li><a href=\"/ChangeLog-{$major}.php#{$ver}\">ChangeLog</a></li>";
    }
    echo "\n <li>\n  Download:\n";
    echo "<ul>\n";

    if (!$museum) {
        foreach (array_merge($source, $windows) as $src) {
            echo " <li>\n";
            if (isset($src['filename'])) {
                download_link($src["filename"], $src["name"]); echo "<br>\n";
                if (isset($src['sha256'])) {
                    echo sha256_html($src['sha256']), "\n";
                }
            } else {
                echo "<a href=\"{$src['link']}\">{$src['name']}</a>";
            }
            echo " </li>\n";
        }

    } else { /* $museum */
        foreach ($source as $src) {
            if (!isset($src["filename"])) {
                continue;
            }
            printf('<li><a href="https://museum.php.net/php%d/%s">%s</a></li>',
                   $major, $src["filename"], $src["name"]);
        }
        foreach ($windows as $src) {
            printf('<li><a href="https://museum.php.net/%s/%s">%s</a></li>',
                   ($major == 5 ? "php5" : "win32"), $src["filename"], $src["name"]);
        }
    }

    echo "</ul>\n";
    echo "</li>\n";
    echo "</ul>\n";
}
