<?php

use phpweb\News\ConferenceSchedule;
use phpweb\News\NewsHandler;

$_SERVER['BASE_PAGE'] = 'support.php';
require_once __DIR__ . '/../include/prepend.inc';

// Sidebar teaser with the same upcoming conferences as listed on the conferences page.
$schedule = new ConferenceSchedule((new NewsHandler())->getConferences(), gmdate('Y-m-d'));
$upcomingConferenceLinks = '';
foreach ($schedule->upcomingConferences as $conference) {
    $link = preg_replace('~^(http://php.net/|https://www.php.net/)~', '', $conference['id']);
    $upcomingConferenceLinks .= sprintf(
        "\n      <li><a href=\"%s\">%s</a></li>",
        $conference['newsImage']['link'] ?? $link,
        $conference['title'],
    );
}

$upcomingConferencesPanel = $upcomingConferenceLinks === '' ? '' : '
<div class="panel">
  <div class="headline">Upcoming conferences</div>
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
<div class="panel">
    <div class="headline">Issues with this site</div>
    <div class="body">
      <p>This site is open-source, with source code hosted on
      <a href="https://github.com/php/web-php">GitHub</a>.
      </p>
      <p>
      If you have a problem or suggestion in connection with the PHP.net
      website, <a href="/contact.php">please contact the webmasters</a>
      or file an issue on GitHub</a>.
      </p>
      <p>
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
    ],
);
?>

<h2 id="user-groups-events">User Groups & Events</h2>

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

<p>For day-to-day help and troubleshooting, the broader PHP community is very active in a few places:</p>

<ul>
 <li>
  <strong>Discord:</strong> there are many community-ran servers for chat-based help and discussion. Here are a couple of popular ones:
  <ul>
   <li><a href="https://phpc.chat/">phpc.chat</a></li>
   <li><a href="https://discord.gg/php-developers-484326318851358720">PHP Developers</a></li>
  </ul>
 </li>
 <li>
  <strong>IRC:</strong> real-time chat at <a href="https://libera.chat/">Libera.Chat</a> in <strong>#phpc</strong>.
  This channel is also bridged with Discord via <a href="https://phpc.chat/">phpc.chat</a>.
 </li>
</ul>
<ul>
 <li>
  <strong>Reddit:</strong> <a href="https://www.reddit.com/r/PHP/">r/PHP</a>
 </li>
</ul>
<ul>
 <li>
  <strong>Stack Overflow:</strong> browse or ask questions using the <a href="https://stackoverflow.com/questions/tagged/php">php tag</a>.
 </li>
</ul>
<ul>
 <li>
  <strong>Mailing Lists:</strong> less active outside the Internals list (viewable at <a href="https://externals.io">externals.io</a>).
  See descriptions and archives of all mailing lists at <a href="https://news-web.php.net/">news-web.php.net</a>.
 </li>
</ul>
<ul>
 <li>
  <strong><a href="https://phpc.tv">phpc.tv</a>:</strong> streaming and recorded videos from the community,
  with no ads baked into the platform.
 </li>
</ul>

<?php site_footer(['sidebar' => $SIDEBAR_DATA]); ?>
