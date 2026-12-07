<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/shared-manual.inc';
$TOC = array();
$TOC_DEPRECATED = array();
$PARENTS = array();

$setup = array (
  'home' => 
  array (
    0 => 'index.php',
    1 => 'PHP Manual',
  ),
  'head' => 
  array (
    0 => 'UTF-8',
    1 => 'extensions',
  ),
  'this' => 
  array (
    0 => 'index.php',
    1 => 'PHP Third-Party Extension Manual',
    2 => 'PHP Third-Party Extension Manual',
  ),
  'up' => 
  array (
    0 => NULL,
    1 => NULL,
  ),
  'prev' => 
  array (
    0 => NULL,
    1 => NULL,
  ),
  'next' => 
  array (
    0 => NULL,
    1 => NULL,
  ),
  'alternatives' => 
  array (
  ),
  'source' => 
  array (
    'lang' => 'extensions',
    'path' => 'manual.xml',
  ),
  'history' => 
  array (
  ),
  'extra_header_links' => 
  array (
    'rel' => 'alternate',
    'href' => '/manual/extensions/feeds/index.atom',
    'type' => 'application/atom+xml',
  ),
);
$setup["toc"] = $TOC;
$setup["toc_deprecated"] = $TOC_DEPRECATED;
$setup["parents"] = $PARENTS;
manual_setup($setup);

contributors($setup);

?>
<div id="index" class="set">
 <h1 class="title">PHP Third-Party Extension Manual</h1>
 
<div class="info">
  <div class="pubdate">2026-12-07</div>

  <div class="abstract">
   <p class="simpara">
    This manual documents third-party <abbr title="PHP: Hypertext Preprocessor">PHP</abbr> extensions:
    extensions that are maintained outside the
    <code class="literal">php-src</code> repository, and are typically distributed
    via <abbr title="PHP Extension Community Library">PECL</abbr> or <abbr>PIE</abbr>.
   </p>
   <p class="simpara">
    It complements the main PHP manual, which documents the language
    itself and the extensions bundled with PHP, available at
    <a href="https://www.php.net/docs.php" class="link external">&raquo;&nbsp;https://www.php.net/docs.php</a>.
   </p>
  </div>

  

 </div>


 

 
 

<ul class="chunklist chunklist_set"><li><a href="copyright.php">Copyright</a></li><li><a href="langref.php">Core Language Reference</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="language.types.php">Types</a></li><li><a href="reserved.interfaces.php">Predefined Interfaces and Classes</a></li><li><a href="reserved.exceptions.php">Predefined Exceptions</a></li><li><a href="reserved.constants.php">Predefined Constants</a></li></ul></li><li><a href="extensions.php">Third-Party Extensions</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="book.apcu.php">APCu</a> — APC User Cache</li><li><a href="book.cmark.php">CommonMark</a></li><li><a href="book.componere.php">Componere</a></li><li><a href="book.cubrid.php">CUBRID</a></li><li><a href="book.dbase.php">dBase</a></li><li><a href="book.dio.php">Direct IO</a></li><li><a href="book.ds.php">Data Structures</a></li><li><a href="book.eio.php">Eio</a></li><li><a href="book.ev.php">Ev</a></li><li><a href="book.event.php">Event</a></li><li><a href="book.expect.php">Expect</a></li><li><a href="book.fann.php">FANN</a> — FANN (Fast Artificial Neural Network)</li><li><a href="book.fdf.php">FDF</a> — Forms Data Format</li><li><a href="book.gearman.php">Gearman</a></li><li><a href="book.gender.php">Gender</a> — Determine gender of firstnames</li><li><a href="book.geoip.php">GeoIP</a> — Geo IP Location</li><li><a href="book.gmagick.php">Gmagick</a></li><li><a href="book.gnupg.php">GnuPG</a> — GNU Privacy Guard</li><li><a href="book.hrtime.php">HRTime</a> — High resolution timing</li><li><a href="book.ibase.php">Firebird/InterBase</a></li><li><a href="book.ibm-db2.php">IBM DB2</a> — IBM DB2, Cloudscape and Apache Derby</li><li><a href="book.igbinary.php">Igbinary</a></li><li><a href="book.imagick.php">ImageMagick</a> — Image Processing (ImageMagick)</li><li><a href="book.inotify.php">Inotify</a></li><li><a href="book.lua.php">Lua</a></li><li><a href="book.luasandbox.php">LuaSandbox</a></li><li><a href="book.lzf.php">LZF</a></li><li><a href="book.mailparse.php">Mailparse</a></li><li><a href="book.mcrypt.php">Mcrypt</a></li><li><a href="book.memcache.php">Memcache</a></li><li><a href="book.memcached.php">Memcached</a></li><li><a href="book.mongodb.php">MongoDB</a> — MongoDB Extension</li><li><a href="book.mqseries.php">mqseries</a></li><li><a href="book.mysql.php">MySQL (Original)</a> — Original MySQL API</li><li><a href="book.mysql-xdevapi.php">Mysql_xdevapi</a></li><li><a href="book.oauth.php">OAuth</a></li><li><a href="book.openal.php">OpenAL</a> — OpenAL Audio Bindings</li><li><a href="book.operator.php">Operator Overloading</a> — Operator Overloading for Objects</li><li><a href="book.parallel.php">parallel</a></li><li><a href="book.parle.php">Parle</a> — Parsing and lexing</li><li><a href="book.ps.php">PS</a> — PostScript document creation</li><li><a href="book.pthreads.php">pthreads</a></li><li><a href="book.quickhash.php">Quickhash</a></li><li><a href="book.radius.php">Radius</a></li><li><a href="book.rar.php">Rar</a> — Rar Archiving</li><li><a href="book.recode.php">Recode</a> — GNU Recode</li><li><a href="book.rnp.php">Rnp</a></li><li><a href="book.rpminfo.php">RpmInfo</a></li><li><a href="book.rrd.php">RRD</a> — RRDtool</li><li><a href="book.runkit7.php">runkit7</a></li><li><a href="book.scoutapm.php">ScoutAPM</a></li><li><a href="book.seaslog.php">Seaslog</a></li><li><a href="book.simdjson.php">Simdjson</a></li><li><a href="book.solr.php">Solr</a> — Apache Solr</li><li><a href="book.sqlsrv.php">SQLSRV</a> — Microsoft SQL Server Driver for PHP</li><li><a href="book.ssdeep.php">ssdeep</a> — ssdeep Fuzzy Hashing</li><li><a href="book.ssh2.php">SSH2</a> — Secure Shell2</li><li><a href="book.stats.php">Statistics</a></li><li><a href="book.stomp.php">Stomp</a> — Stomp Client</li><li><a href="book.svm.php">SVM</a> — Support Vector Machine</li><li><a href="book.svn.php">SVN</a> — Subversion</li><li><a href="book.swoole.php">Swoole</a></li><li><a href="book.sync.php">Sync</a></li><li><a href="book.taint.php">Taint</a></li><li><a href="book.tcpwrap.php">TCP</a> — TCP Wrappers</li><li><a href="book.trader.php">Trader</a> — Technical Analysis for Traders</li><li><a href="book.ui.php">UI</a></li><li><a href="book.uopz.php">uopz</a> — User Operations for Zend</li><li><a href="book.v8js.php">V8js</a> — V8 Javascript Engine Integration</li><li><a href="book.var_representation.php">var_representation</a></li><li><a href="book.varnish.php">Varnish</a></li><li><a href="book.wddx.php">WDDX</a></li><li><a href="book.win32service.php">win32service</a></li><li><a href="book.wincache.php">WinCache</a> — Windows Cache for PHP</li><li><a href="book.wkhtmltox.php">wkhtmltox</a></li><li><a href="book.xattr.php">xattr</a></li><li><a href="book.xdiff.php">xdiff</a></li><li><a href="book.xhprof.php">Xhprof</a> — Hierarchical Profiler</li><li><a href="book.xlswriter.php">XLSWriter</a></li><li><a href="book.xmldiff.php">XMLDiff</a> — XML diff and merge</li><li><a href="book.xmlrpc.php">XML-RPC</a></li><li><a href="book.xpass.php">Xpass</a></li><li><a href="book.yac.php">Yac</a></li><li><a href="book.yaconf.php">Yaconf</a></li><li><a href="book.yaf.php">Yaf</a> — Yet Another Framework</li><li><a href="book.yaml.php">Yaml</a> — YAML Data Serialization</li><li><a href="book.yar.php">Yar</a> — Yet Another RPC Framework</li><li><a href="book.yaz.php">YAZ</a></li><li><a href="book.zmq.php">0MQ messaging</a> — ZMQ</li><li><a href="book.zookeeper.php">ZooKeeper</a></li></ul></li></ul></div><?php manual_footer($setup); ?>