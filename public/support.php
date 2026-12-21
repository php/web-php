<?php

$_SERVER['BASE_PAGE'] = 'support.php';
require_once __DIR__ . '/../include/prepend.inc';
require_once __DIR__ . '/include/pregen-confs.inc';

// Sidebar teaser mirroring the "Upcoming conferences" panel on the front page.
$upcomingConferenceLinks = '';
$conferenceTeasers = $CONF_TEASER['conference'] ?? [];
if (is_array($conferenceTeasers)) {
    foreach (array_slice($conferenceTeasers, 0, 4) as $url => $title) {
        $title = (string) preg_replace("'([A-Za-z0-9])([\s:\-,]*?)call for(.*?)$'i", '$1', (string) $title);
        $upcomingConferenceLinks .= sprintf(
            "\n      <li><a href=\"%s\" title=\"%s\">%s</a></li>",
            htmlspecialchars((string) $url, ENT_QUOTES),
            htmlspecialchars($title, ENT_QUOTES),
            htmlspecialchars($title, ENT_QUOTES),
        );
    }
}

$upcomingConferencesPanel = $upcomingConferenceLinks === '' ? '' : '
<div class="panel">
  <a href="/conferences" class="headline" title="Upcoming conferences">Upcoming conferences</a>
  <div class="body">
    <ul>' . $upcomingConferenceLinks . '
    </ul>
  </div>
</div>';

$SIDEBAR_DATA = '
<div class="panel">
  <div class="headline">Table of Contents</div>
  <div class="body">
    <ul>
    <li><a href="#user-groups-events">User Groups &amp; Events</a></li>
    <li><a href="#online-communities">Online Communities</a></li>
    </ul>
  </div>
</div>' . $upcomingConferencesPanel . '
<div class="panel" id="webmasters">
    <div class="headline">Issues with this site</div>
    <div class="body">
      <p>This site is open-source, with source code hosted on
      <a href="https://github.com/php/web-php">GitHub</a>.
      </p>
      <p>
      If you have a problem or suggestion in connection with the PHP.net
      website, <a href="/contact.php">please contact the webmasters</a>
      or file an issue on GitHub.
      </p>
      <p id="documentation">
      If you have a problem with setting up or using PHP, refer to the
      <a href="/docs.php">documentation</a>
      or use one of the other resources on this page instead of contacting the
      webmasters.
      </p>
    </div>
</div>
';

site_header(
    'Community',
    [
        'current' => 'help',
        'sidebar' => $SIDEBAR_DATA,
        'sidebar_type' => 'nav',
        'cache_control' => 15 * 60, // 15 minutes
    ],
);
?>

<h2 id="user-groups-events">User Groups &amp; Events</h2>

<p>Connect with local and regional PHP User Groups and find upcoming meetups, conferences, and training sessions:</p>

<ul>
    <li><strong><a href="http://php.ug/">PHP.ug</a>:</strong> a world map of active PHP user groups, including when their next events are held.
    You can also <a href="https://php.ug/ug/promote">add your user group</a> to the directory.</li>
</ul><ul>
    <li><strong><a href="/conferences/">Conferences</a>:</strong> organized by various members of its community.
    See the sidebar of this page for upcoming events. To add your PHP-related conference to the list,
    <a href="https://wiki.php.net/conferences">follow these instructions</a>.</li>
</ul>

<h2 id="online-communities">Online Communities</h2>

<p id="community-support">For day-to-day help and troubleshooting, the broader PHP community is very active in a few places:</p>

<ul>
 <li>
  <strong>Discord:</strong> there are many community-ran servers for chat-based help and discussion. Here are a couple of popular ones:
  <ul>
   <li><a href="https://phpc.chat/">phpc.chat</a></li>
   <li><a href="https://discord.gg/php-developers-484326318851358720">PHP Developers</a></li>
  </ul>
 </li>
</ul>
<ul id="archive">
 <li id="mailing-lists">
  <strong>Mailing Lists:</strong> less active outside the <a href="https://news-web.php.net/php.internals">internals</a> list.
  See descriptions and archives of all mailing lists at <a id="newsgroups" href="https://news-web.php.net/">news-web.php.net</a>.
 </li>
</ul>
<ul>
 <li>
  <strong><a href="https://phpc.tv">phpc.tv</a>:</strong> streaming and recorded videos from the community,
  with no ads baked into the platform.
 </li>
</ul>
<ul>
 <li>
  <strong>Reddit:</strong> <a href="https://www.reddit.com/r/PHP/">r/PHP</a>
 </li>
</ul>
<ul>
 <li>
  <strong>IRC:</strong> real-time chat at <a href="https://libera.chat/">Libera.Chat</a> in <strong>#phpc</strong>.
  This channel is also bridged with Discord via <a href="https://phpc.chat/">phpc.chat</a>.
 </li>
</ul>
<ul>
 <li>
  <strong>Stack Overflow:</strong> browse or ask questions using the <a href="https://stackoverflow.com/questions/tagged/php">php tag</a>.
 </li>
</ul>

<?php site_footer(); ?>
