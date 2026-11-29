<?php
$_SERVER['BASE_PAGE'] = 'support.php';
require_once __DIR__ . '/../include/prepend.inc';

$SIDEBAR_DATA = '
<div class="panel">
  <div class="headline">Table of Contents</div>
  <div class="body">
    <ul>
      <li><a href="#online">Online</a></li>
      <li><a href="#user-groups-events">User Groups &amp; Events</a></li>
      <li><a href="#archive">Archive (Legacy resources)</a></li>
    </ul>
  </div>
</div>
<div class="panel">
    <div class="headline">Issues with this site</div>
    <div class="body">
      <p>This site is open-source, with source code hosted on
      <a href="https://github.com/php/web-php">GitHub</a>.
      </p>
      <p>
      If you have a problem or suggestion in connection with the PHP.net
      website, <a href="/contact.php">please contact the webmasters</a>
      or file an issue on GitHub,</a>.
      </p>
      <p>
      If you have problems setting up PHP or using some functionality,
      refer to the documentation or use one of the other resources on this page
      instead of contacting the webmasters.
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

<p>You casn find the PHP community both online and in-person.</p>

<h2 id="online">Online</h2>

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

<h2 id="user-groups-events">In-Person</h2>

<p>
 See <a href="http://php.ug/">PHP.ug</a> for a directory of active regional PHP user groups.
</p>
<p>
 PHP also has a number of  <a href="/conferences/">conferences</a> around the world organized by various members of its community.
</p>

<h2 id="archive">Archive (Legacy Resources)</h2>

<h3 id="mailing-lists">Mailing Lists</h3>
<p>
 Historically, a number of mailing lists were devoted to talking about PHP and related projects. While
 many are no longer active, you can still find their descriptions and archives on <a href="mailing-lists.php">this page</a>.
</p>

<h3 id="newsgroups">Newsgroups</h3>
<p>
 There was a PHP language NNTP newsgroup at comp.lang.php, and many of our support mailing
 lists are also reflected onto our news server at <a href="news://news.php.net">news://news.php.net/</a>.
 The server also has a read only web interface at
 <a href="https://news-web.php.net/">https://news-web.php.net/</a>.
</p>
<p>
 Please note that these are legacy resources and primarily useful for historical reference.
</p>

<?php site_footer(['sidebar' => $SIDEBAR_DATA]); ?>
