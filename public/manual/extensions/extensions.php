<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/shared-manual.inc';
$TOC = array();
$TOC_DEPRECATED = array();
$PARENTS = array();
include_once dirname(__FILE__) ."/toc/index.inc";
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
    0 => 'extensions.php',
    1 => 'Third-Party Extensions',
    2 => 'Third-Party Extensions',
  ),
  'up' => 
  array (
    0 => 'index.php',
    1 => 'PHP Third-Party Extension Manual',
  ),
  'prev' => 
  array (
    0 => 'reserved.constants.php',
    1 => 'Predefined Constants',
  ),
  'next' => 
  array (
    0 => 'book.apcu.php',
    1 => 'APCu',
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
    'href' => '/manual/extensions/feeds/extensions.atom',
    'type' => 'application/atom+xml',
  ),
);
$setup["toc"] = $TOC;
$setup["toc_deprecated"] = $TOC_DEPRECATED;
$setup["parents"] = $PARENTS;
manual_setup($setup);

contributors($setup);

?>
<div id="extensions" class="set">
  <h1 class="title">Third-Party Extensions</h1>
  




  




  




  




  







  







  






  




  




  




  




  






  







  




  




  



  





  




  




  




  




  



  








  




  




  




  




  




  




  




  







  






  





  




  






  




  




  



  




  







  








  




  




  




  




  





  




  




  




  






  




  




  



  







  




  



  




  








  




  





  





  






  




  






  







  






  







  






  






  




  






  





  







  







  




  







  







  






  







  






  







  




  






  






  






  







  






  







  







  







  
 <ul class="chunklist chunklist_set"><li><a href="book.apcu.php">APCu</a> — APC User Cache<ul class="chunklist chunklist_set chunklist_children"><li><a href="apcu.setup.php">Installing/Configuring</a></li><li><a href="apcu.constants.php">Predefined Constants</a></li><li><a href="ref.apcu.php">APCu Functions</a></li><li><a href="class.apcuiterator.php">APCUIterator</a> — The APCUIterator class</li></ul></li><li><a href="book.cmark.php">CommonMark</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="cmark.setup.php">Installing/Configuring</a></li><li><a href="cmark.constants.php">Predefined Constants</a></li><li><a href="class.commonmark-node-document.php">CommonMark\Node\Document</a> — Document concrete CommonMark\Node</li><li><a href="class.commonmark-node-heading.php">CommonMark\Node\Heading</a> — Heading concrete CommonMark\Node</li><li><a href="class.commonmark-node-paragraph.php">CommonMark\Node\Paragraph</a> — Paragraph concrete CommonMark\Node</li><li><a href="class.commonmark-node-blockquote.php">CommonMark\Node\BlockQuote</a> — BlockQuote concrete CommonMark\Node</li><li><a href="class.commonmark-node-bulletlist.php">CommonMark\Node\BulletList</a> — BulletList concrete CommonMark\Node</li><li><a href="class.commonmark-node-orderedlist.php">CommonMark\Node\OrderedList</a> — OrderedList concrete CommonMark\Node</li><li><a href="class.commonmark-node-item.php">CommonMark\Node\Item</a> — Item concrete CommonMark\Node</li><li><a href="class.commonmark-node-text.php">CommonMark\Node\Text</a> — Text concrete CommonMark\Node</li><li><a href="class.commonmark-node-text-strong.php">CommonMark\Node\Text\Strong</a> — Strong concrete CommonMark\Node</li><li><a href="class.commonmark-node-text-emphasis.php">CommonMark\Node\Text\Emphasis</a> — Emphasis concrete CommonMark\Node</li><li><a href="class.commonmark-node-thematicbreak.php">CommonMark\Node\ThematicBreak</a> — ThematicBreak concrete CommonMark\Node</li><li><a href="class.commonmark-node-softbreak.php">CommonMark\Node\SoftBreak</a> — SoftBreak concrete CommonMark\Node</li><li><a href="class.commonmark-node-linebreak.php">CommonMark\Node\LineBreak</a> — LineBreak concrete CommonMark\Node</li><li><a href="class.commonmark-node-code.php">CommonMark\Node\Code</a> — Code concrete CommonMark\Node</li><li><a href="class.commonmark-node-codeblock.php">CommonMark\Node\CodeBlock</a> — CodeBlock concrete CommonMark\Node</li><li><a href="class.commonmark-node-htmlblock.php">CommonMark\Node\HTMLBlock</a> — HTMLBlock concrete CommonMark\Node</li><li><a href="class.commonmark-node-htmlinline.php">CommonMark\Node\HTMLInline</a> — HTMLInline concrete CommonMark\Node</li><li><a href="class.commonmark-node-image.php">CommonMark\Node\Image</a> — Image concrete CommonMark\Node</li><li><a href="class.commonmark-node-link.php">CommonMark\Node\Link</a> — Link concrete CommonMark\Node</li><li><a href="class.commonmark-node-customblock.php">CommonMark\Node\CustomBlock</a> — CustomBlock concrete CommonMark\Node</li><li><a href="class.commonmark-node-custominline.php">CommonMark\Node\CustomInline</a> — CustomInline concrete CommonMark\Node</li><li><a href="class.commonmark-node.php">CommonMark\Node</a> — Abstract CommonMark\Node</li><li><a href="class.commonmark-interfaces-ivisitor.php">CommonMark\Interfaces\IVisitor</a> — The CommonMark\Interfaces\IVisitor interface</li><li><a href="class.commonmark-interfaces-ivisitable.php">CommonMark\Interfaces\IVisitable</a> — The CommonMark\Interfaces\IVisitable interface</li><li><a href="class.commonmark-parser.php">CommonMark\Parser</a> — The CommonMark\Parser class</li><li><a href="class.commonmark-cql.php">CommonMark\CQL</a> — The CommonMark\CQL class</li><li><a href="ref.cmark.php">CommonMark Functions</a></li></ul></li><li><a href="book.componere.php">Componere</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="componere.setup.php">Installing/Configuring</a></li><li><a href="class.componere-abstract-definition.php">Componere\Abstract\Definition</a> — The Componere\Abstract\Definition class</li><li><a href="class.componere-definition.php">Componere\Definition</a> — The Componere\Definition class</li><li><a href="class.componere-patch.php">Componere\Patch</a> — The Componere\Patch class</li><li><a href="class.componere-method.php">Componere\Method</a> — The Componere\Method class</li><li><a href="class.componere-value.php">Componere\Value</a> — The Componere\Value class</li><li><a href="reference.componere.php">Componere Functions</a></li></ul></li><li><a href="book.cubrid.php">CUBRID</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="cubrid.setup.php">Installing/Configuring</a></li><li><a href="cubrid.constants.php">Predefined Constants</a></li><li><a href="cubrid.examples.php">Examples</a></li><li><a href="ref.cubrid.php">CUBRID Functions</a></li><li><a href="cubridmysql.cubrid.php">CUBRID MySQL Compatibility Functions</a></li><li><a href="oldaliases.cubrid.php">CUBRID Obsolete Aliases and Functions</a></li></ul></li><li><a href="book.dbase.php">dBase</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="dbase.setup.php">Installing/Configuring</a></li><li><a href="dbase.constants.php">Predefined Constants</a></li><li><a href="ref.dbase.php">dBase Functions</a></li></ul></li><li><a href="book.dio.php">Direct IO</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="dio.setup.php">Installing/Configuring</a></li><li><a href="dio.constants.php">Predefined Constants</a></li><li><a href="ref.dio.php">Direct IO Functions</a></li></ul></li><li><a href="book.ds.php">Data Structures</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="ds.setup.php">Installing/Configuring</a></li><li><a href="ds.examples.php">Examples</a></li><li><a href="class.ds-collection.php">Ds\Collection</a> — The Collection interface</li><li><a href="class.ds-hashable.php">Ds\Hashable</a> — The Hashable interface</li><li><a href="class.ds-sequence.php">Ds\Sequence</a> — The Sequence interface</li><li><a href="class.ds-vector.php">Ds\Vector</a> — The Vector class</li><li><a href="class.ds-deque.php">Ds\Deque</a> — The Deque class</li><li><a href="class.ds-map.php">Ds\Map</a> — The Map class</li><li><a href="class.ds-pair.php">Ds\Pair</a> — The Pair class</li><li><a href="class.ds-set.php">Ds\Set</a> — The Set class</li><li><a href="class.ds-stack.php">Ds\Stack</a> — The Stack class</li><li><a href="class.ds-queue.php">Ds\Queue</a> — The Queue class</li><li><a href="class.ds-priorityqueue.php">Ds\PriorityQueue</a> — The PriorityQueue class</li></ul></li><li><a href="book.eio.php">Eio</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="eio.setup.php">Installing/Configuring</a></li><li><a href="eio.constants.php">Predefined Constants</a></li><li><a href="eio.examples.php">Examples</a></li><li><a href="ref.eio.php">Eio Functions</a></li></ul></li><li><a href="book.ev.php">Ev</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="ev.setup.php">Installing/Configuring</a></li><li><a href="ev.examples.php">Examples</a></li><li><a href="ev.watchers.php">Watchers</a></li><li><a href="ev.watcher-callbacks.php">Watcher callbacks</a></li><li><a href="ev.periodic-modes.php">Periodic watcher operation modes</a></li><li><a href="class.ev.php">Ev</a> — The Ev class</li><li><a href="class.evcheck.php">EvCheck</a> — The EvCheck class</li><li><a href="class.evchild.php">EvChild</a> — The EvChild class</li><li><a href="class.evembed.php">EvEmbed</a> — The EvEmbed class</li><li><a href="class.evfork.php">EvFork</a> — The EvFork class</li><li><a href="class.evidle.php">EvIdle</a> — The EvIdle class</li><li><a href="class.evio.php">EvIo</a> — The EvIo class</li><li><a href="class.evloop.php">EvLoop</a> — The EvLoop class</li><li><a href="class.evperiodic.php">EvPeriodic</a> — The EvPeriodic class</li><li><a href="class.evprepare.php">EvPrepare</a> — The EvPrepare class</li><li><a href="class.evsignal.php">EvSignal</a> — The EvSignal class</li><li><a href="class.evstat.php">EvStat</a> — The EvStat class</li><li><a href="class.evtimer.php">EvTimer</a> — The EvTimer class</li><li><a href="class.evwatcher.php">EvWatcher</a> — The EvWatcher class</li></ul></li><li><a href="book.event.php">Event</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="event.setup.php">Installing/Configuring</a></li><li><a href="event.examples.php">Examples</a></li><li><a href="event.flags.php">Event flags</a></li><li><a href="event.persistence.php">About event persistence</a></li><li><a href="event.callbacks.php">Event callbacks</a></li><li><a href="event.constructing.signal.events.php">Constructing signal events</a></li><li><a href="class.event.php">Event</a> — The Event class</li><li><a href="class.eventbase.php">EventBase</a> — The EventBase class</li><li><a href="class.eventbuffer.php">EventBuffer</a> — The EventBuffer class</li><li><a href="class.eventbufferevent.php">EventBufferEvent</a> — The EventBufferEvent class</li><li><a href="eventbufferevent.about.callbacks.php">About buffer event callbacks</a></li><li><a href="class.eventconfig.php">EventConfig</a> — The EventConfig class</li><li><a href="class.eventdnsbase.php">EventDnsBase</a> — The EventDnsBase class</li><li><a href="class.eventhttp.php">EventHttp</a> — The EventHttp class</li><li><a href="class.eventhttpconnection.php">EventHttpConnection</a> — The EventHttpConnection class</li><li><a href="class.eventhttprequest.php">EventHttpRequest</a> — The EventHttpRequest class</li><li><a href="class.eventlistener.php">EventListener</a> — The EventListener class</li><li><a href="class.eventsslcontext.php">EventSslContext</a> — The EventSslContext class</li><li><a href="class.eventutil.php">EventUtil</a> — The EventUtil class</li><li><a href="class.eventexception.php">EventException</a> — The EventException class</li></ul></li><li><a href="book.expect.php">Expect</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="expect.setup.php">Installing/Configuring</a></li><li><a href="expect.constants.php">Predefined Constants</a></li><li><a href="expect.examples.php">Examples</a></li><li><a href="ref.expect.php">Expect Functions</a></li></ul></li><li><a href="book.fann.php">FANN</a> — FANN (Fast Artificial Neural Network)<ul class="chunklist chunklist_set chunklist_children"><li><a href="fann.setup.php">Installing/Configuring</a></li><li><a href="fann.constants.php">Predefined Constants</a></li><li><a href="fann.examples.php">Examples</a></li><li><a href="ref.fann.php">Fann Functions</a></li><li><a href="class.fannconnection.php">FANNConnection</a> — The FANNConnection class</li></ul></li><li><a href="book.fdf.php">FDF</a> — Forms Data Format<ul class="chunklist chunklist_set chunklist_children"><li><a href="fdf.setup.php">Installing/Configuring</a></li><li><a href="fdf.constants.php">Predefined Constants</a></li><li><a href="fdf.examples.php">Examples</a></li><li><a href="ref.fdf.php">FDF Functions</a></li></ul></li><li><a href="book.gearman.php">Gearman</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="gearman.setup.php">Installing/Configuring</a></li><li><a href="gearman.constants.php">Predefined Constants</a></li><li><a href="gearman.examples.php">Examples</a></li><li><a href="class.gearmanclient.php">GearmanClient</a> — The GearmanClient class</li><li><a href="class.gearmanjob.php">GearmanJob</a> — The GearmanJob class</li><li><a href="class.gearmantask.php">GearmanTask</a> — The GearmanTask class</li><li><a href="class.gearmanworker.php">GearmanWorker</a> — The GearmanWorker class</li><li><a href="class.gearmanexception.php">GearmanException</a> — The GearmanException class</li></ul></li><li><a href="book.gender.php">Gender</a> — Determine gender of firstnames<ul class="chunklist chunklist_set chunklist_children"><li><a href="gender.setup.php">Installing/Configuring</a></li><li><a href="gender.examples.php">Examples</a></li><li><a href="class.gender.php">Gender\Gender</a> — The Gender\Gender class</li></ul></li><li><a href="book.geoip.php">GeoIP</a> — Geo IP Location<ul class="chunklist chunklist_set chunklist_children"><li><a href="geoip.setup.php">Installing/Configuring</a></li><li><a href="geoip.constants.php">Predefined Constants</a></li><li><a href="ref.geoip.php">GeoIP Functions</a></li></ul></li><li><a href="book.gmagick.php">Gmagick</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="gmagick.setup.php">Installing/Configuring</a></li><li><a href="gmagick.constants.php">Predefined Constants</a></li><li><a href="gmagick.examples.php">Examples</a></li><li><a href="class.gmagick.php">Gmagick</a> — The Gmagick class</li><li><a href="class.gmagickdraw.php">GmagickDraw</a> — The GmagickDraw class</li><li><a href="class.gmagickpixel.php">GmagickPixel</a> — The GmagickPixel class</li><li><a href="class.gmagickexception.php">GmagickException</a> — The GmagickException class</li><li><a href="class.gmagickpixelexception.php">GmagickPixelException</a> — The GmagickPixelException class</li></ul></li><li><a href="book.gnupg.php">GnuPG</a> — GNU Privacy Guard<ul class="chunklist chunklist_set chunklist_children"><li><a href="gnupg.setup.php">Installing/Configuring</a></li><li><a href="gnupg.constants.php">Predefined Constants</a></li><li><a href="gnupg.examples.php">Examples</a></li><li><a href="ref.gnupg.php">GnuPG Functions</a></li></ul></li><li><a href="book.hrtime.php">HRTime</a> — High resolution timing<ul class="chunklist chunklist_set chunklist_children"><li><a href="hrtime.setup.php">Installing/Configuring</a></li><li><a href="hrtime.examples.php">Examples</a></li><li><a href="class.hrtime-performancecounter.php">HRTime\PerformanceCounter</a> — The HRTime\PerformanceCounter class</li><li><a href="class.hrtime-stopwatch.php">HRTime\StopWatch</a> — The HRTime\StopWatch class</li><li><a href="class.hrtime-unit.php">HRTime\Unit</a> — The HRTime\Unit class</li></ul></li><li><a href="book.ibase.php">Firebird/InterBase</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="ibase.setup.php">Installing/Configuring</a></li><li><a href="ibase.constants.php">Predefined Constants</a></li><li><a href="ref.ibase.php">Firebird/InterBase Functions</a></li></ul></li><li><a href="book.ibm-db2.php">IBM DB2</a> — IBM DB2, Cloudscape and Apache Derby<ul class="chunklist chunklist_set chunklist_children"><li><a href="ibm-db2.setup.php">Installing/Configuring</a></li><li><a href="ibm-db2.constants.php">Predefined Constants</a></li><li><a href="ref.ibm-db2.php">IBM DB2 Functions</a></li></ul></li><li><a href="book.igbinary.php">Igbinary</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="igbinary.setup.php">Installing/Configuring</a></li><li><a href="ref.igbinary.php">Igbinary Functions</a></li></ul></li><li><a href="book.imagick.php">ImageMagick</a> — Image Processing (ImageMagick)<ul class="chunklist chunklist_set chunklist_children"><li><a href="imagick.setup.php">Installing/Configuring</a></li><li><a href="imagick.constants.php">Predefined Constants</a></li><li><a href="imagick.examples.php">Examples</a></li><li><a href="class.imagick.php">Imagick</a> — The Imagick class</li><li><a href="class.imagickdraw.php">ImagickDraw</a> — The ImagickDraw class</li><li><a href="class.imagickdrawexception.php">ImagickDrawException</a> — The ImagickDrawException class</li><li><a href="class.imagickexception.php">ImagickException</a> — The ImagickException class</li><li><a href="class.imagickkernel.php">ImagickKernel</a> — The ImagickKernel class</li><li><a href="class.imagickkernelexception.php">ImagickKernelException</a> — The ImagickKernelException class</li><li><a href="class.imagickpixel.php">ImagickPixel</a> — The ImagickPixel class</li><li><a href="class.imagickpixelexception.php">ImagickPixelException</a> — The ImagickPixelException class</li><li><a href="class.imagickpixeliterator.php">ImagickPixelIterator</a> — The ImagickPixelIterator class</li><li><a href="class.imagickpixeliteratorexception.php">ImagickPixelIteratorException</a> — The ImagickPixelIteratorException class</li></ul></li><li><a href="book.inotify.php">Inotify</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="inotify.setup.php">Installing/Configuring</a></li><li><a href="inotify.constants.php">Predefined Constants</a></li><li><a href="ref.inotify.php">Inotify Functions</a></li></ul></li><li><a href="book.lua.php">Lua</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="lua.setup.php">Installing/Configuring</a></li><li><a href="class.lua.php">Lua</a> — The Lua class</li><li><a href="class.luaclosure.php">LuaClosure</a> — The LuaClosure class</li><li><a href="class.luaexception.php">LuaException</a> — The LuaException class</li></ul></li><li><a href="book.luasandbox.php">LuaSandbox</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="luasandbox.setup.php">Installing/Configuring</a></li><li><a href="reference.luasandbox.differences.php">Differences from Standard Lua</a></li><li><a href="luasandbox.examples.php">Examples</a></li><li><a href="class.luasandbox.php">LuaSandbox</a> — The LuaSandbox class</li><li><a href="class.luasandboxfunction.php">LuaSandboxFunction</a> — The LuaSandboxFunction class</li><li><a href="class.luasandboxerror.php">LuaSandboxError</a> — The LuaSandboxError class</li><li><a href="class.luasandboxerrorerror.php">LuaSandboxErrorError</a> — The LuaSandboxErrorError class</li><li><a href="class.luasandboxfatalerror.php">LuaSandboxFatalError</a> — The LuaSandboxFatalError class</li><li><a href="class.luasandboxmemoryerror.php">LuaSandboxMemoryError</a> — The LuaSandboxMemoryError class</li><li><a href="class.luasandboxruntimeerror.php">LuaSandboxRuntimeError</a> — The LuaSandboxRuntimeError class</li><li><a href="class.luasandboxsyntaxerror.php">LuaSandboxSyntaxError</a> — The LuaSandboxSyntaxError class</li><li><a href="class.luasandboxtimeouterror.php">LuaSandboxTimeoutError</a> — The LuaSandboxTimeoutError class</li></ul></li><li><a href="book.lzf.php">LZF</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="lzf.setup.php">Installing/Configuring</a></li><li><a href="ref.lzf.php">LZF Functions</a></li></ul></li><li><a href="book.mailparse.php">Mailparse</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="mailparse.setup.php">Installing/Configuring</a></li><li><a href="mailparse.constants.php">Predefined Constants</a></li><li><a href="ref.mailparse.php">Mailparse Functions</a></li></ul></li><li><a href="book.mcrypt.php">Mcrypt</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="mcrypt.setup.php">Installing/Configuring</a></li><li><a href="mcrypt.constants.php">Predefined Constants</a></li><li><a href="mcrypt.ciphers.php">Mcrypt ciphers</a></li><li><a href="ref.mcrypt.php">Mcrypt Functions</a></li></ul></li><li><a href="book.memcache.php">Memcache</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="memcache.setup.php">Installing/Configuring</a></li><li><a href="memcache.constants.php">Predefined Constants</a></li><li><a href="memcache.examples.php">Examples</a></li><li><a href="class.memcache.php">Memcache</a> — The Memcache class</li><li><a href="ref.memcache.php">Memcache Functions</a></li></ul></li><li><a href="book.memcached.php">Memcached</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="memcached.setup.php">Installing/Configuring</a></li><li><a href="memcached.constants.php">Predefined Constants</a></li><li><a href="memcached.expiration.php">Expiration Times</a></li><li><a href="memcached.callbacks.php">Callbacks</a></li><li><a href="memcached.sessions.php">Sessions support</a></li><li><a href="class.memcached.php">Memcached</a> — The Memcached class</li><li><a href="class.memcachedexception.php">MemcachedException</a> — The MemcachedException class</li></ul></li><li><a href="book.mongodb.php">MongoDB</a> — MongoDB Extension<ul class="chunklist chunklist_set chunklist_children"><li><a href="mongodb.setup.php">Installing/Configuring</a></li><li><a href="mongodb.constants.php">Predefined Constants</a></li><li><a href="mongodb.tutorial.php">Tutorials</a></li><li><a href="mongodb.architecture.php">Driver Architecture and Internals</a> — Explains the driver architecture, and special features</li><li><a href="mongodb.security.php">Security</a></li><li><a href="mongodb.mongodb.php">MongoDB\Driver</a> — MongoDB Extension Classes</li><li><a href="mongodb.bson.php">MongoDB\BSON</a> — MongoDB BSON Classes and Functions</li><li><a href="mongodb.monitoring.php">MongoDB\Driver\Monitoring</a> — Monitoring classes and subscriber functions</li><li><a href="mongodb.exceptions.php">MongoDB\Driver\Exception</a> — Exception classes</li></ul></li><li><a href="book.mqseries.php">mqseries</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="mqseries.setup.php">Installing/Configuring</a></li><li><a href="mqseries.constants.php">Predefined Constants</a></li><li><a href="ref.mqseries.php">mqseries Functions</a></li></ul></li><li><a href="book.mysql.php">MySQL (Original)</a> — Original MySQL API<ul class="chunklist chunklist_set chunklist_children"><li><a href="mysql.setup.php">Installing/Configuring</a></li><li><a href="changelog.mysql.php">Changelog</a></li><li><a href="mysql.constants.php">Predefined Constants</a></li><li><a href="mysql.examples.php">Examples</a></li><li><a href="ref.mysql.php">MySQL Functions</a></li></ul></li><li><a href="book.mysql-xdevapi.php">Mysql_xdevapi</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="mysql-xdevapi.setup.php">Installing/Configuring</a></li><li><a href="mysql-xdevapi.constants.php">Predefined Constants</a></li><li><a href="changelog.mysql_xdevapi.php">Changelog</a></li><li><a href="mysql-xdevapi.examples.php">Examples</a></li><li><a href="ref.mysql-xdevapi.php">Mysql_xdevapi Functions</a></li><li><a href="class.mysql-xdevapi-baseresult.php">mysql_xdevapi\BaseResult</a> — BaseResult interface</li><li><a href="class.mysql-xdevapi-client.php">mysql_xdevapi\Client</a> — Client class</li><li><a href="class.mysql-xdevapi-collection.php">mysql_xdevapi\Collection</a> — Collection class</li><li><a href="class.mysql-xdevapi-collectionadd.php">mysql_xdevapi\CollectionAdd</a> — CollectionAdd class</li><li><a href="class.mysql-xdevapi-collectionfind.php">mysql_xdevapi\CollectionFind</a> — CollectionFind class</li><li><a href="class.mysql-xdevapi-collectionmodify.php">mysql_xdevapi\CollectionModify</a> — CollectionModify class</li><li><a href="class.mysql-xdevapi-collectionremove.php">mysql_xdevapi\CollectionRemove</a> — CollectionRemove class</li><li><a href="class.mysql-xdevapi-columnresult.php">mysql_xdevapi\ColumnResult</a> — ColumnResult class</li><li><a href="class.mysql-xdevapi-crudoperationbindable.php">mysql_xdevapi\CrudOperationBindable</a> — CrudOperationBindable interface</li><li><a href="class.mysql-xdevapi-crudoperationlimitable.php">mysql_xdevapi\CrudOperationLimitable</a> — CrudOperationLimitable interface</li><li><a href="class.mysql-xdevapi-crudoperationskippable.php">mysql_xdevapi\CrudOperationSkippable</a> — CrudOperationSkippable interface</li><li><a href="class.mysql-xdevapi-crudoperationsortable.php">mysql_xdevapi\CrudOperationSortable</a> — CrudOperationSortable interface</li><li><a href="class.mysql-xdevapi-databaseobject.php">mysql_xdevapi\DatabaseObject</a> — DatabaseObject interface</li><li><a href="class.mysql-xdevapi-docresult.php">mysql_xdevapi\DocResult</a> — DocResult class</li><li><a href="class.mysql-xdevapi-driver.php">mysql_xdevapi\Driver</a> — Driver class</li><li><a href="class.mysql-xdevapi-exception.php">mysql_xdevapi\Exception</a> — Exception class</li><li><a href="class.mysql-xdevapi-executable.php">mysql_xdevapi\Executable</a> — Executable interface</li><li><a href="class.mysql-xdevapi-executionstatus.php">mysql_xdevapi\ExecutionStatus</a> — ExecutionStatus class</li><li><a href="class.mysql-xdevapi-expression.php">mysql_xdevapi\Expression</a> — Expression class</li><li><a href="class.mysql-xdevapi-fieldmetadata.php">mysql_xdevapi\FieldMetadata</a> — FieldMetadata class</li><li><a href="class.mysql-xdevapi-result.php">mysql_xdevapi\Result</a> — Result class</li><li><a href="class.mysql-xdevapi-rowresult.php">mysql_xdevapi\RowResult</a> — RowResult class</li><li><a href="class.mysql-xdevapi-schema.php">mysql_xdevapi\Schema</a> — Schema class</li><li><a href="class.mysql-xdevapi-schemaobject.php">mysql_xdevapi\SchemaObject</a> — SchemaObject interface</li><li><a href="class.mysql-xdevapi-session.php">mysql_xdevapi\Session</a> — Session class</li><li><a href="class.mysql-xdevapi-sqlstatement.php">mysql_xdevapi\SqlStatement</a> — SqlStatement class</li><li><a href="class.mysql-xdevapi-sqlstatementresult.php">mysql_xdevapi\SqlStatementResult</a> — SqlStatementResult class</li><li><a href="class.mysql-xdevapi-statement.php">mysql_xdevapi\Statement</a> — Statement class</li><li><a href="class.mysql-xdevapi-table.php">mysql_xdevapi\Table</a> — Table class</li><li><a href="class.mysql-xdevapi-tabledelete.php">mysql_xdevapi\TableDelete</a> — TableDelete class</li><li><a href="class.mysql-xdevapi-tableinsert.php">mysql_xdevapi\TableInsert</a> — TableInsert class</li><li><a href="class.mysql-xdevapi-tableselect.php">mysql_xdevapi\TableSelect</a> — TableSelect class</li><li><a href="class.mysql-xdevapi-tableupdate.php">mysql_xdevapi\TableUpdate</a> — TableUpdate class</li><li><a href="class.mysql-xdevapi-warning.php">mysql_xdevapi\Warning</a> — Warning class</li></ul></li><li><a href="book.oauth.php">OAuth</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="oauth.setup.php">Installing/Configuring</a></li><li><a href="oauth.constants.php">Predefined Constants</a></li><li><a href="oauth.examples.php">Examples</a></li><li><a href="ref.oauth.php">OAuth Functions</a></li><li><a href="class.oauth.php">OAuth</a> — The OAuth class</li><li><a href="class.oauthprovider.php">OAuthProvider</a> — The OAuthProvider class</li><li><a href="class.oauthexception.php">OAuthException</a> — OAuthException class</li></ul></li><li><a href="book.openal.php">OpenAL</a> — OpenAL Audio Bindings<ul class="chunklist chunklist_set chunklist_children"><li><a href="openal.setup.php">Installing/Configuring</a></li><li><a href="openal.constants.php">Predefined Constants</a></li><li><a href="ref.openal.php">OpenAL Functions</a></li></ul></li><li><a href="book.operator.php">Operator Overloading</a> — Operator Overloading for Objects<ul class="chunklist chunklist_set chunklist_children"><li><a href="operator.setup.php">Installing/Configuring</a></li><li><a href="operator.overloading.php">Operator Overloading Magic Methods</a></li></ul></li><li><a href="book.parallel.php">parallel</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="parallel.setup.php">Installation</a></li><li><a href="philosophy.parallel.php">Philosophy</a></li><li><a href="functional.parallel.php">Functional API</a></li><li><a href="class.parallel-runtime.php">parallel\Runtime</a> — The parallel\Runtime class</li><li><a href="class.parallel-future.php">parallel\Future</a> — The parallel\Future class</li><li><a href="class.parallel-channel.php">parallel\Channel</a> — The parallel\Channel class</li><li><a href="class.parallel-events.php">parallel\Events</a> — The parallel\Events class</li><li><a href="class.parallel-events-input.php">parallel\Events\Input</a> — The parallel\Events\Input class</li><li><a href="class.parallel-events-event.php">parallel\Events\Event</a> — The parallel\Events\Event class</li><li><a href="class.parallel-events-event-type.php">parallel\Events\Event\Type</a> — The parallel\Events\Event\Type class</li><li><a href="class.parallel-sync.php">parallel\Sync</a> — The parallel\Sync class</li></ul></li><li><a href="book.parle.php">Parle</a> — Parsing and lexing<ul class="chunklist chunklist_set chunklist_children"><li><a href="parle.setup.php">Installing/Configuring</a></li><li><a href="parle.constants.php">Predefined Constants</a></li><li><a href="parle.pattern.matching.php">Pattern matching</a> — Parle pattern matching</li><li><a href="parle.examples.php">Examples</a></li><li><a href="class.parle-lexer.php">Parle\Lexer</a> — The Parle\Lexer class</li><li><a href="class.parle-rlexer.php">Parle\RLexer</a> — The Parle\RLexer class</li><li><a href="class.parle-parser.php">Parle\Parser</a> — The Parle\Parser class</li><li><a href="class.parle-rparser.php">Parle\RParser</a> — The Parle\RParser class</li><li><a href="class.parle-stack.php">Parle\Stack</a> — The Parle\Stack class</li><li><a href="class.parle-token.php">Parle\Token</a> — The Parle\Token class</li><li><a href="class.parle-errorinfo.php">Parle\ErrorInfo</a> — The Parle\ErrorInfo class</li><li><a href="class.parle-lexerexception.php">Parle\LexerException</a> — The Parle\LexerException class</li><li><a href="class.parle-parserexception.php">Parle\ParserException</a> — The Parle\ParserException class</li></ul></li><li><a href="book.ps.php">PS</a> — PostScript document creation<ul class="chunklist chunklist_set chunklist_children"><li><a href="ps.setup.php">Installing/Configuring</a></li><li><a href="ps.constants.php">Predefined Constants</a></li><li><a href="ref.ps.php">PS Functions</a></li></ul></li><li><a href="book.pthreads.php">pthreads</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="pthreads.setup.php">Installing/Configuring</a></li><li><a href="pthreads.constants.php">Predefined Constants</a></li><li><a href="class.threaded.php">Threaded</a> — The Threaded class</li><li><a href="class.thread.php">Thread</a> — The Thread class</li><li><a href="class.worker.php">Worker</a> — The Worker class</li><li><a href="class.collectable.php">Collectable</a> — The Collectable interface</li><li><a href="class.pool.php">Pool</a> — The Pool class</li><li><a href="class.volatile.php">Volatile</a> — The Volatile class</li></ul></li><li><a href="book.quickhash.php">Quickhash</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="quickhash.setup.php">Installing/Configuring</a></li><li><a href="quickhash.examples.php">Examples</a></li><li><a href="class.quickhashintset.php">QuickHashIntSet</a> — The QuickHashIntSet class</li><li><a href="class.quickhashinthash.php">QuickHashIntHash</a> — The QuickHashIntHash class</li><li><a href="class.quickhashstringinthash.php">QuickHashStringIntHash</a> — The QuickHashStringIntHash class</li><li><a href="class.quickhashintstringhash.php">QuickHashIntStringHash</a> — The QuickHashIntStringHash class</li></ul></li><li><a href="book.radius.php">Radius</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="radius.setup.php">Installing/Configuring</a></li><li><a href="radius.constants.php">Predefined Constants</a></li><li><a href="radius.examples.php">Examples</a></li><li><a href="ref.radius.php">Radius Functions</a></li></ul></li><li><a href="book.rar.php">Rar</a> — Rar Archiving<ul class="chunklist chunklist_set chunklist_children"><li><a href="rar.setup.php">Installing/Configuring</a></li><li><a href="rar.constants.php">Predefined Constants</a></li><li><a href="rar.examples.php">Examples</a></li><li><a href="ref.rar.php">Rar Functions</a></li><li><a href="class.rararchive.php">RarArchive</a> — The RarArchive class</li><li><a href="class.rarentry.php">RarEntry</a> — The RarEntry class</li><li><a href="class.rarexception.php">RarException</a> — The RarException class</li></ul></li><li><a href="book.recode.php">Recode</a> — GNU Recode<ul class="chunklist chunklist_set chunklist_children"><li><a href="recode.setup.php">Installing/Configuring</a></li><li><a href="ref.recode.php">Recode Functions</a></li></ul></li><li><a href="book.rnp.php">Rnp</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="rnp.setup.php">Installing/Configuring</a></li><li><a href="rnp.constants.php">Predefined Constants</a></li><li><a href="rnp.examples.php">Examples</a></li><li><a href="ref.rnp.php">Rnp Functions</a></li><li><a href="class.rnpffi.php">RnpFFI</a> — The RnpFFI class</li></ul></li><li><a href="book.rpminfo.php">RpmInfo</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="rpminfo.setup.php">Installing/Configuring</a></li><li><a href="rpminfo.constants.php">Predefined Constants</a></li><li><a href="ref.rpminfo.php">RpmInfo Functions</a></li></ul></li><li><a href="book.rrd.php">RRD</a> — RRDtool<ul class="chunklist chunklist_set chunklist_children"><li><a href="rrd.setup.php">Installing/Configuring</a></li><li><a href="rrd.examples.php">Examples</a></li><li><a href="ref.rrd.php">RRD Functions</a></li><li><a href="class.rrdcreator.php">RRDCreator</a> — The RRDCreator class</li><li><a href="class.rrdgraph.php">RRDGraph</a> — The RRDGraph class</li><li><a href="class.rrdupdater.php">RRDUpdater</a> — The RRDUpdater class</li></ul></li><li><a href="book.runkit7.php">runkit7</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="runkit7.setup.php">Installing/Configuring</a></li><li><a href="runkit7.constants.php">Predefined Constants</a></li><li><a href="ref.runkit7.php">runkit7 Functions</a></li></ul></li><li><a href="book.scoutapm.php">ScoutAPM</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="scoutapm.setup.php">Installing/Configuring</a></li><li><a href="ref.scoutapm.php">Scoutapm Functions</a></li></ul></li><li><a href="book.seaslog.php">Seaslog</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="seaslog.setup.php">Installing/Configuring</a></li><li><a href="seaslog.constants.php">Predefined Constants</a></li><li><a href="seaslog.examples.php">Examples</a></li><li><a href="ref.seaslog.php">Seaslog Functions</a></li><li><a href="class.seaslog.php">SeasLog</a> — The SeasLog class</li></ul></li><li><a href="book.simdjson.php">Simdjson</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="simdjson.setup.php">Installing/Configuring</a></li><li><a href="simdjson.constants.php">Predefined Constants</a></li><li><a href="ref.simdjson.php">Simdjson Functions</a></li><li><a href="class.simdjsonexception.php">SimdJsonException</a> — The SimdJsonException class</li><li><a href="class.simdjsonvalueerror.php">SimdJsonValueError</a> — The SimdJsonValueError class</li></ul></li><li><a href="book.solr.php">Solr</a> — Apache Solr<ul class="chunklist chunklist_set chunklist_children"><li><a href="solr.setup.php">Installing/Configuring</a></li><li><a href="solr.constants.php">Predefined Constants</a></li><li><a href="ref.solr.php">Solr Functions</a></li><li><a href="solr.examples.php">Examples</a></li><li><a href="class.solrutils.php">SolrUtils</a> — The SolrUtils class</li><li><a href="class.solrinputdocument.php">SolrInputDocument</a> — The SolrInputDocument class</li><li><a href="class.solrdocument.php">SolrDocument</a> — The SolrDocument class</li><li><a href="class.solrdocumentfield.php">SolrDocumentField</a> — The SolrDocumentField class</li><li><a href="class.solrobject.php">SolrObject</a> — The SolrObject class</li><li><a href="class.solrclient.php">SolrClient</a> — The SolrClient class</li><li><a href="class.solrresponse.php">SolrResponse</a> — The SolrResponse class</li><li><a href="class.solrqueryresponse.php">SolrQueryResponse</a> — The SolrQueryResponse class</li><li><a href="class.solrupdateresponse.php">SolrUpdateResponse</a> — The SolrUpdateResponse class</li><li><a href="class.solrpingresponse.php">SolrPingResponse</a> — The SolrPingResponse class</li><li><a href="class.solrgenericresponse.php">SolrGenericResponse</a> — The SolrGenericResponse class</li><li><a href="class.solrparams.php">SolrParams</a> — The SolrParams class</li><li><a href="class.solrmodifiableparams.php">SolrModifiableParams</a> — The SolrModifiableParams class</li><li><a href="class.solrquery.php">SolrQuery</a> — The SolrQuery class</li><li><a href="class.solrdismaxquery.php">SolrDisMaxQuery</a> — The SolrDisMaxQuery class</li><li><a href="class.solrcollapsefunction.php">SolrCollapseFunction</a> — The SolrCollapseFunction class</li><li><a href="class.solrexception.php">SolrException</a> — The SolrException class</li><li><a href="class.solrclientexception.php">SolrClientException</a> — The SolrClientException class</li><li><a href="class.solrserverexception.php">SolrServerException</a> — The SolrServerException class</li><li><a href="class.solrillegalargumentexception.php">SolrIllegalArgumentException</a> — The SolrIllegalArgumentException class</li><li><a href="class.solrillegaloperationexception.php">SolrIllegalOperationException</a> — The SolrIllegalOperationException class</li><li><a href="class.solrmissingmandatoryparameterexception.php">SolrMissingMandatoryParameterException</a> — The SolrMissingMandatoryParameterException class</li></ul></li><li><a href="book.sqlsrv.php">SQLSRV</a> — Microsoft SQL Server Driver for PHP<ul class="chunklist chunklist_set chunklist_children"><li><a href="sqlsrv.setup.php">Installing/Configuring</a></li><li><a href="sqlsrv.constants.php">Predefined Constants</a></li><li><a href="ref.sqlsrv.php">SQLSRV Functions</a></li></ul></li><li><a href="book.ssdeep.php">ssdeep</a> — ssdeep Fuzzy Hashing<ul class="chunklist chunklist_set chunklist_children"><li><a href="ssdeep.setup.php">Installing/Configuring</a></li><li><a href="ref.ssdeep.php">ssdeep Functions</a></li></ul></li><li><a href="book.ssh2.php">SSH2</a> — Secure Shell2<ul class="chunklist chunklist_set chunklist_children"><li><a href="ssh2.setup.php">Installing/Configuring</a></li><li><a href="ssh2.constants.php">Predefined Constants</a></li><li><a href="ref.ssh2.php">SSH2 Functions</a></li></ul></li><li><a href="book.stats.php">Statistics</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="stats.setup.php">Installing/Configuring</a></li><li><a href="ref.stats.php">Statistic Functions</a></li></ul></li><li><a href="book.stomp.php">Stomp</a> — Stomp Client<ul class="chunklist chunklist_set chunklist_children"><li><a href="stomp.setup.php">Installing/Configuring</a></li><li><a href="stomp.examples.php">Examples</a></li><li><a href="ref.stomp.php">Stomp Functions</a></li><li><a href="class.stomp.php">Stomp</a> — The Stomp class</li><li><a href="class.stompframe.php">StompFrame</a> — The StompFrame class</li><li><a href="class.stompexception.php">StompException</a> — The StompException class</li></ul></li><li><a href="book.svm.php">SVM</a> — Support Vector Machine<ul class="chunklist chunklist_set chunklist_children"><li><a href="svm.setup.php">Installing/Configuring</a></li><li><a href="svm.examples.php">Examples</a></li><li><a href="class.svm.php">SVM</a> — The SVM class</li><li><a href="class.svmmodel.php">SVMModel</a> — The SVMModel class</li><li><a href="class.svmexception.php">SVMException</a> — The SVMException class</li></ul></li><li><a href="book.svn.php">SVN</a> — Subversion<ul class="chunklist chunklist_set chunklist_children"><li><a href="svn.setup.php">Installing/Configuring</a></li><li><a href="svn.constants.php">Predefined Constants</a></li><li><a href="ref.svn.php">SVN Functions</a></li></ul></li><li><a href="book.swoole.php">Swoole</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="swoole.setup.php">Installing/Configuring</a></li><li><a href="swoole.constants.php">Predefined Constants</a></li><li><a href="ref.swoole-funcs.php">Swoole Functions</a></li><li><a href="class.swoole-async.php">Swoole\Async</a> — The Swoole\Async class</li><li><a href="class.swoole-atomic.php">Swoole\Atomic</a> — The Swoole\Atomic class</li><li><a href="class.swoole-buffer.php">Swoole\Buffer</a> — The Swoole\Buffer class</li><li><a href="class.swoole-channel.php">Swoole\Channel</a> — The Swoole\Channel class</li><li><a href="class.swoole-client.php">Swoole\Client</a> — The Swoole\Client class</li><li><a href="class.swoole-connection-iterator.php">Swoole\Connection\Iterator</a> — The Swoole\Connection\Iterator class</li><li><a href="class.swoole-coroutine.php">Swoole\Coroutine</a> — The Swoole\Coroutine class</li><li><a href="class.swoole-coroutine-lock.php">Swoole\Coroutine\Lock</a> — The Swoole\Coroutine\Lock class</li><li><a href="class.swoole-event.php">Swoole\Event</a> — The Swoole\Event class</li><li><a href="class.swoole-exception.php">Swoole\Exception</a> — The Swoole\Exception class</li><li><a href="class.swoole-http-client.php">Swoole\Http\Client</a> — The Swoole\Http\Client class</li><li><a href="class.swoole-http-request.php">Swoole\Http\Request</a> — The Swoole\Http\Request class</li><li><a href="class.swoole-http-response.php">Swoole\Http\Response</a> — The Swoole\Http\Response class</li><li><a href="class.swoole-http-server.php">Swoole\Http\Server</a> — The Swoole\Http\Server class</li><li><a href="class.swoole-lock.php">Swoole\Lock</a> — The Swoole\Lock class</li><li><a href="class.swoole-mmap.php">Swoole\Mmap</a> — The Swoole\Mmap class</li><li><a href="class.swoole-module.php">Swoole\Module</a> — The Swoole\Module class</li><li><a href="class.swoole-mysql.php">Swoole\MySQL</a> — The Swoole\MySQL class</li><li><a href="class.swoole-mysql-exception.php">Swoole\MySQL\Exception</a> — The Swoole\MySQL\Exception class</li><li><a href="class.swoole-process.php">Swoole\Process</a> — The Swoole\Process class</li><li><a href="class.swoole-redis-server.php">Swoole\Redis\Server</a> — The Swoole\Redis\Server class</li><li><a href="class.swoole-runtime.php">Swoole\Runtime</a> — The Swoole\Runtime class</li><li><a href="class.swoole-serialize.php">Swoole\Serialize</a> — The Swoole\Serialize class</li><li><a href="class.swoole-server.php">Swoole\Server</a> — The Swoole\Server class</li><li><a href="class.swoole-table.php">Swoole\Table</a> — The Swoole\Table class</li><li><a href="class.swoole-timer.php">Swoole\Timer</a> — The Swoole\Timer class</li><li><a href="class.swoole-websocket-frame.php">Swoole\WebSocket\Frame</a> — The Swoole\WebSocket\Frame class</li><li><a href="class.swoole-websocket-server.php">Swoole\WebSocket\Server</a> — The Swoole\WebSocket\Server class</li></ul></li><li><a href="book.sync.php">Sync</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="sync.setup.php">Installing/Configuring</a></li><li><a href="class.syncmutex.php">SyncMutex</a> — The SyncMutex class</li><li><a href="class.syncsemaphore.php">SyncSemaphore</a> — The SyncSemaphore class</li><li><a href="class.syncevent.php">SyncEvent</a> — The SyncEvent class</li><li><a href="class.syncreaderwriter.php">SyncReaderWriter</a> — The SyncReaderWriter class</li><li><a href="class.syncsharedmemory.php">SyncSharedMemory</a> — The SyncSharedMemory class</li></ul></li><li><a href="book.taint.php">Taint</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="taint.setup.php">Installing/Configuring</a></li><li><a href="taint.detail.php">Propagation and Checked Sinks</a></li><li><a href="ref.taint.php">Taint Functions</a></li></ul></li><li><a href="book.tcpwrap.php">TCP</a> — TCP Wrappers<ul class="chunklist chunklist_set chunklist_children"><li><a href="tcpwrap.setup.php">Installing/Configuring</a></li><li><a href="ref.tcpwrap.php">TCP Functions</a></li></ul></li><li><a href="book.trader.php">Trader</a> — Technical Analysis for Traders<ul class="chunklist chunklist_set chunklist_children"><li><a href="trader.setup.php">Installing/Configuring</a></li><li><a href="trader.constants.php">Predefined Constants</a></li><li><a href="ref.trader.php">Trader Functions</a></li></ul></li><li><a href="book.ui.php">UI</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="ui.setup.php">Installing/Configuring</a></li><li><a href="class.ui-point.php">UI\Point</a> — Represents a position (x,y)</li><li><a href="class.ui-size.php">UI\Size</a> — Represents dimensions (width, height)</li><li><a href="class.ui-window.php">UI\Window</a> — Window</li><li><a href="class.ui-control.php">UI\Control</a> — Control</li><li><a href="class.ui-menu.php">UI\Menu</a> — Menu</li><li><a href="class.ui-menuitem.php">UI\MenuItem</a> — Menu Item</li><li><a href="class.ui-area.php">UI\Area</a> — Area</li><li><a href="class.ui-executor.php">UI\Executor</a> — Execution Scheduler</li><li><a href="class.ui-controls-tab.php">UI\Controls\Tab</a> — Tab Control</li><li><a href="class.ui-controls-check.php">UI\Controls\Check</a> — Check Control</li><li><a href="class.ui-controls-button.php">UI\Controls\Button</a> — Button Control</li><li><a href="class.ui-controls-colorbutton.php">UI\Controls\ColorButton</a> — ColorButton Control</li><li><a href="class.ui-controls-label.php">UI\Controls\Label</a> — Label Control</li><li><a href="class.ui-controls-entry.php">UI\Controls\Entry</a> — Entry Control</li><li><a href="class.ui-controls-multilineentry.php">UI\Controls\MultilineEntry</a> — MultilineEntry Control</li><li><a href="class.ui-controls-spin.php">UI\Controls\Spin</a> — Spin Control</li><li><a href="class.ui-controls-slider.php">UI\Controls\Slider</a> — Slider Control</li><li><a href="class.ui-controls-progress.php">UI\Controls\Progress</a> — Progress Control</li><li><a href="class.ui-controls-separator.php">UI\Controls\Separator</a> — Control Separator</li><li><a href="class.ui-controls-combo.php">UI\Controls\Combo</a> — Combo Control</li><li><a href="class.ui-controls-editablecombo.php">UI\Controls\EditableCombo</a> — EditableCombo Control</li><li><a href="class.ui-controls-radio.php">UI\Controls\Radio</a> — Radio Control</li><li><a href="class.ui-controls-picker.php">UI\Controls\Picker</a> — Picker Control</li><li><a href="class.ui-controls-form.php">UI\Controls\Form</a> — Control Form (Arrangement)</li><li><a href="class.ui-controls-grid.php">UI\Controls\Grid</a> — Control Grid (Arrangement)</li><li><a href="class.ui-controls-group.php">UI\Controls\Group</a> — Control Group (Arrangement)</li><li><a href="class.ui-controls-box.php">UI\Controls\Box</a> — Control Box (Arrangement)</li><li><a href="class.ui-draw-pen.php">UI\Draw\Pen</a> — Draw Pen</li><li><a href="class.ui-draw-path.php">UI\Draw\Path</a> — Draw Path</li><li><a href="class.ui-draw-matrix.php">UI\Draw\Matrix</a> — Draw Matrix</li><li><a href="class.ui-draw-color.php">UI\Draw\Color</a> — Color Representation</li><li><a href="class.ui-draw-stroke.php">UI\Draw\Stroke</a> — Draw Stroke</li><li><a href="class.ui-draw-brush.php">UI\Draw\Brush</a> — Brushes</li><li><a href="class.ui-draw-brush-gradient.php">UI\Draw\Brush\Gradient</a> — Gradient Brushes</li><li><a href="class.ui-draw-brush-lineargradient.php">UI\Draw\Brush\LinearGradient</a> — Linear Gradient</li><li><a href="class.ui-draw-brush-radialgradient.php">UI\Draw\Brush\RadialGradient</a> — Radial Gradient</li><li><a href="class.ui-draw-text-layout.php">UI\Draw\Text\Layout</a> — Represents Text Layout</li><li><a href="class.ui-draw-text-font.php">UI\Draw\Text\Font</a> — Represents a Font</li><li><a href="class.ui-draw-text-font-descriptor.php">UI\Draw\Text\Font\Descriptor</a> — Font Descriptor</li><li><a href="ref.ui.php">UI Functions</a></li><li><a href="class.ui-draw-text-font-weight.php">UI\Draw\Text\Font\Weight</a> — Font Weight Settings</li><li><a href="class.ui-draw-text-font-italic.php">UI\Draw\Text\Font\Italic</a> — Italic Font Settings</li><li><a href="class.ui-draw-text-font-stretch.php">UI\Draw\Text\Font\Stretch</a> — Font Stretch Settings</li><li><a href="class.ui-draw-line-cap.php">UI\Draw\Line\Cap</a> — Line Cap Settings</li><li><a href="class.ui-draw-line-join.php">UI\Draw\Line\Join</a> — Line Join Settings</li><li><a href="class.ui-key.php">UI\Key</a> — Key Identifiers</li><li><a href="class.ui-exception-invalidargumentexception.php">UI\Exception\InvalidArgumentException</a> — InvalidArgumentException</li><li><a href="class.ui-exception-runtimeexception.php">UI\Exception\RuntimeException</a> — RuntimeException</li></ul></li><li><a href="book.uopz.php">uopz</a> — User Operations for Zend<ul class="chunklist chunklist_set chunklist_children"><li><a href="uopz.setup.php">Installing/Configuring</a></li><li><a href="uopz.constants.php">Predefined Constants</a></li><li><a href="ref.uopz.php">Uopz Functions</a></li></ul></li><li><a href="book.v8js.php">V8js</a> — V8 Javascript Engine Integration<ul class="chunklist chunklist_set chunklist_children"><li><a href="v8js.setup.php">Installing/Configuring</a></li><li><a href="v8js.examples.php">Examples</a></li><li><a href="class.v8js.php">V8Js</a> — The V8Js class</li><li><a href="class.v8jsexception.php">V8JsException</a> — The V8JsException class</li></ul></li><li><a href="book.var_representation.php">var_representation</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="var-representation.setup.php">Installing/Configuring</a></li><li><a href="var-representation.constants.php">Predefined Constants</a></li><li><a href="ref.var-representation.php">var_representation Functions</a></li></ul></li><li><a href="book.varnish.php">Varnish</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="varnish.setup.php">Installing/Configuring</a></li><li><a href="varnish.constants.php">Predefined Constants</a></li><li><a href="varnish.examples.php">Examples</a></li><li><a href="class.varnishadmin.php">VarnishAdmin</a> — The VarnishAdmin class</li><li><a href="class.varnishstat.php">VarnishStat</a> — The VarnishStat class</li><li><a href="class.varnishlog.php">VarnishLog</a> — The VarnishLog class</li><li><a href="class.varnishexception.php">VarnishException</a> — The VarnishException class</li></ul></li><li><a href="book.wddx.php">WDDX</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="wddx.setup.php">Installing/Configuring</a></li><li><a href="wddx.examples.php">Examples</a></li><li><a href="ref.wddx.php">WDDX Functions</a></li></ul></li><li><a href="book.win32service.php">win32service</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="win32service.setup.php">Installing/Configuring</a></li><li><a href="win32service.constants.php">Predefined Constants</a></li><li><a href="class.win32serviceexception.php">Win32ServiceException</a> — The Win32ServiceException class</li><li><a href="class.win32service-rightinfo.php">Win32Service\RightInfo</a> — The Win32Service\RightInfo class</li><li><a href="win32service.examples.php">Examples</a></li><li><a href="ref.win32service.php">win32service Functions</a></li></ul></li><li><a href="book.wincache.php">WinCache</a> — Windows Cache for PHP<ul class="chunklist chunklist_set chunklist_children"><li><a href="wincache.setup.php">Installing/Configuring</a></li><li><a href="ref.wincache.php">WinCache Functions</a></li><li><a href="wincache.win32build.php">Building for Windows</a></li></ul></li><li><a href="book.wkhtmltox.php">wkhtmltox</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="wkhtmltox.setup.php">Installing/Configuring</a></li><li><a href="class.wkhtmltox-pdf-converter.php">wkhtmltox\PDF\Converter</a> — The wkhtmltox\PDF\Converter class</li><li><a href="class.wkhtmltox-pdf-object.php">wkhtmltox\PDF\Object</a> — The wkhtmltox\PDF\Object class</li><li><a href="class.wkhtmltox-image-converter.php">wkhtmltox\Image\Converter</a> — The wkhtmltox\Image\Converter class</li></ul></li><li><a href="book.xattr.php">xattr</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="xattr.setup.php">Installing/Configuring</a></li><li><a href="xattr.constants.php">Predefined Constants</a></li><li><a href="ref.xattr.php">xattr Functions</a></li></ul></li><li><a href="book.xdiff.php">xdiff</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="xdiff.setup.php">Installing/Configuring</a></li><li><a href="xdiff.constants.php">Predefined Constants</a></li><li><a href="ref.xdiff.php">xdiff Functions</a></li></ul></li><li><a href="book.xhprof.php">Xhprof</a> — Hierarchical Profiler<ul class="chunklist chunklist_set chunklist_children"><li><a href="xhprof.setup.php">Installing/Configuring</a></li><li><a href="xhprof.constants.php">Predefined Constants</a></li><li><a href="xhprof.examples.php">Examples</a></li><li><a href="ref.xhprof.php">Xhprof Functions</a></li></ul></li><li><a href="book.xlswriter.php">XLSWriter</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="xlswriter.setup.php">Installing/Configuring</a></li><li><a href="class.vtiful-kernel-excel.php">Vtiful\Kernel\Excel</a> — The Vtiful\Kernel\Excel class</li><li><a href="class.vtiful-kernel-format.php">Vtiful\Kernel\Format</a> — The Vtiful\Kernel\Format class</li></ul></li><li><a href="book.xmldiff.php">XMLDiff</a> — XML diff and merge<ul class="chunklist chunklist_set chunklist_children"><li><a href="xmldiff.setup.php">Installing/Configuring</a></li><li><a href="class.xmldiff-base.php">XMLDiff\Base</a> — The XMLDiff\Base class</li><li><a href="class.xmldiff-dom.php">XMLDiff\DOM</a> — The XMLDiff\DOM class</li><li><a href="class.xmldiff-memory.php">XMLDiff\Memory</a> — The XMLDiff\Memory class</li><li><a href="class.xmldiff-file.php">XMLDiff\File</a> — The XMLDiff\File class</li><li><a href="class.xmldiff-exception.php">XMLDiff\Exception</a> — The XMLDiff\Exception class</li></ul></li><li><a href="book.xmlrpc.php">XML-RPC</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="xmlrpc.setup.php">Installing/Configuring</a></li><li><a href="ref.xmlrpc.php">XML-RPC Functions</a></li></ul></li><li><a href="book.xpass.php">Xpass</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="xpass.setup.php">Installing/Configuring</a></li><li><a href="xpass.constants.php">Predefined Constants</a></li><li><a href="ref.xpass.php">Xpass Functions</a></li></ul></li><li><a href="book.yac.php">Yac</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="yac.setup.php">Installing/Configuring</a></li><li><a href="yac.memory-management.php">Memory Management</a></li><li><a href="yac.constants.php">Predefined Constants</a></li><li><a href="class.yac.php">Yac</a> — The Yac class</li></ul></li><li><a href="book.yaconf.php">Yaconf</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="yaconf.setup.php">Installing/Configuring</a></li><li><a href="class.yaconf.php">Yaconf</a> — The Yaconf class</li></ul></li><li><a href="book.yaf.php">Yaf</a> — Yet Another Framework<ul class="chunklist chunklist_set chunklist_children"><li><a href="yaf.setup.php">Installing/Configuring</a></li><li><a href="yaf.constants.php">Predefined Constants</a></li><li><a href="yaf.tutorials.php">Examples</a></li><li><a href="yaf.appconfig.php">Application Configuration</a></li><li><a href="class.yaf-application.php">Yaf_Application</a> — The Yaf_Application class</li><li><a href="class.yaf-bootstrap-abstract.php">Yaf_Bootstrap_Abstract</a> — The Yaf_Bootstrap_Abstract class</li><li><a href="class.yaf-dispatcher.php">Yaf_Dispatcher</a> — The Yaf_Dispatcher class</li><li><a href="class.yaf-config-abstract.php">Yaf_Config_Abstract</a> — The Yaf_Config_Abstract class</li><li><a href="class.yaf-config-ini.php">Yaf_Config_Ini</a> — The Yaf_Config_Ini class</li><li><a href="class.yaf-config-simple.php">Yaf_Config_Simple</a> — The Yaf_Config_Simple class</li><li><a href="class.yaf-controller-abstract.php">Yaf_Controller_Abstract</a> — The Yaf_Controller_Abstract class</li><li><a href="class.yaf-action-abstract.php">Yaf_Action_Abstract</a> — The Yaf_Action_Abstract class</li><li><a href="class.yaf-view-interface.php">Yaf_View_Interface</a> — The Yaf_View_Interface class</li><li><a href="class.yaf-view-simple.php">Yaf_View_Simple</a> — The Yaf_View_Simple class</li><li><a href="class.yaf-loader.php">Yaf_Loader</a> — The Yaf_Loader class</li><li><a href="class.yaf-plugin-abstract.php">Yaf_Plugin_Abstract</a> — The Yaf_Plugin_Abstract class</li><li><a href="class.yaf-registry.php">Yaf_Registry</a> — The Yaf_Registry class</li><li><a href="class.yaf-request-abstract.php">Yaf_Request_Abstract</a> — The Yaf_Request_Abstract class</li><li><a href="class.yaf-request-http.php">Yaf_Request_Http</a> — The Yaf_Request_Http class</li><li><a href="class.yaf-request-simple.php">Yaf_Request_Simple</a> — The Yaf_Request_Simple class</li><li><a href="class.yaf-response-abstract.php">Yaf_Response_Abstract</a> — The Yaf_Response_Abstract class</li><li><a href="class.yaf-response-cli.php">Yaf_Response_Cli</a> — The Yaf_Response_Cli class</li><li><a href="class.yaf-response-http.php">Yaf_Response_Http</a> — The Yaf_Response_Http class</li><li><a href="class.yaf-route-interface.php">Yaf_Route_Interface</a> — The Yaf_Route_Interface class</li><li><a href="class.yaf-route-map.php">Yaf_Route_Map</a> — The Yaf_Route_Map class</li><li><a href="class.yaf-route-regex.php">Yaf_Route_Regex</a> — The Yaf_Route_Regex class</li><li><a href="class.yaf-route-rewrite.php">Yaf_Route_Rewrite</a> — The Yaf_Route_Rewrite class</li><li><a href="class.yaf-router.php">Yaf_Router</a> — The Yaf_Router class</li><li><a href="class.yaf-route-simple.php">Yaf_Route_Simple</a> — The Yaf_Route_Simple class</li><li><a href="class.yaf-route-static.php">Yaf_Route_Static</a> — The Yaf_Route_Static class</li><li><a href="class.yaf-route-supervar.php">Yaf_Route_Supervar</a> — The Yaf_Route_Supervar class</li><li><a href="class.yaf-session.php">Yaf_Session</a> — The Yaf_Session class</li><li><a href="class.yaf-exception.php">Yaf_Exception</a> — The Yaf_Exception class</li><li><a href="class.yaf-exception-typeerror.php">Yaf_Exception_TypeError</a> — The Yaf_Exception_TypeError class</li><li><a href="class.yaf-exception-startuperror.php">Yaf_Exception_StartupError</a> — The Yaf_Exception_StartupError class</li><li><a href="class.yaf-exception-dispatchfailed.php">Yaf_Exception_DispatchFailed</a> — The Yaf_Exception_DispatchFailed class</li><li><a href="class.yaf-exception-routerfailed.php">Yaf_Exception_RouterFailed</a> — The Yaf_Exception_RouterFailed class</li><li><a href="class.yaf-exception-loadfailed.php">Yaf_Exception_LoadFailed</a> — The Yaf_Exception_LoadFailed class</li><li><a href="class.yaf-exception-loadfailed-module.php">Yaf_Exception_LoadFailed_Module</a> — The Yaf_Exception_LoadFailed_Module class</li><li><a href="class.yaf-exception-loadfailed-controller.php">Yaf_Exception_LoadFailed_Controller</a> — The Yaf_Exception_LoadFailed_Controller class</li><li><a href="class.yaf-exception-loadfailed-action.php">Yaf_Exception_LoadFailed_Action</a> — The Yaf_Exception_LoadFailed_Action class</li><li><a href="class.yaf-exception-loadfailed-view.php">Yaf_Exception_LoadFailed_View</a> — The Yaf_Exception_LoadFailed_View class</li></ul></li><li><a href="book.yaml.php">Yaml</a> — YAML Data Serialization<ul class="chunklist chunklist_set chunklist_children"><li><a href="yaml.setup.php">Installing/Configuring</a></li><li><a href="yaml.constants.php">Predefined Constants</a></li><li><a href="yaml.examples.php">Examples</a></li><li><a href="yaml.callbacks.php">Callbacks</a></li><li><a href="ref.yaml.php">Yaml Functions</a></li></ul></li><li><a href="book.yar.php">Yar</a> — Yet Another RPC Framework<ul class="chunklist chunklist_set chunklist_children"><li><a href="yar.protocol.php">The Yar Protocol</a></li><li><a href="yar.setup.php">Installing/Configuring</a></li><li><a href="yar.constants.php">Predefined Constants</a></li><li><a href="yar.examples.php">Examples</a></li><li><a href="class.yar-server.php">Yar_Server</a> — The Yar_Server class</li><li><a href="class.yar-client.php">Yar_Client</a> — The Yar_Client class</li><li><a href="class.yar-concurrent-client.php">Yar_Concurrent_Client</a> — The Yar_Concurrent_Client class</li><li><a href="class.yar-server-exception.php">Yar_Server_Exception</a> — The Yar_Server_Exception class</li><li><a href="class.yar-server-output-exception.php">Yar_Server_Output_Exception</a> — The Yar_Server_Output_Exception class</li><li><a href="class.yar-server-packager-exception.php">Yar_Server_Packager_Exception</a> — The Yar_Server_Packager_Exception class</li><li><a href="class.yar-server-protocol-exception.php">Yar_Server_Protocol_Exception</a> — The Yar_Server_Protocol_Exception class</li><li><a href="class.yar-server-request-exception.php">Yar_Server_Request_Exception</a> — The Yar_Server_Request_Exception class</li><li><a href="class.yar-client-exception.php">Yar_Client_Exception</a> — The Yar_Client_Exception class</li><li><a href="class.yar-client-packager-exception.php">Yar_Client_Packager_Exception</a> — The Yar_Client_Packager_Exception class</li><li><a href="class.yar-client-protocol-exception.php">Yar_Client_Protocol_Exception</a> — The Yar_Client_Protocol_Exception class</li><li><a href="class.yar-client-transport-exception.php">Yar_Client_Transport_Exception</a> — The Yar_Client_Transport_Exception class</li></ul></li><li><a href="book.yaz.php">YAZ</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="yaz.setup.php">Installing/Configuring</a></li><li><a href="yaz.examples.php">Examples</a></li><li><a href="ref.yaz.php">YAZ Functions</a></li></ul></li><li><a href="book.zmq.php">0MQ messaging</a> — ZMQ<ul class="chunklist chunklist_set chunklist_children"><li><a href="zmq.setup.php">Installing/Configuring</a></li><li><a href="class.zmq.php">ZMQ</a> — The ZMQ class</li><li><a href="class.zmqexception.php">ZMQException</a> — The ZMQException class</li><li><a href="class.zmqcontext.php">ZMQContext</a> — The ZMQContext class</li><li><a href="class.zmqcontextexception.php">ZMQContextException</a> — The ZMQContextException class</li><li><a href="class.zmqsocket.php">ZMQSocket</a> — The ZMQSocket class</li><li><a href="class.zmqsocketexception.php">ZMQSocketException</a> — The ZMQSocketException class</li><li><a href="class.zmqpoll.php">ZMQPoll</a> — The ZMQPoll class</li><li><a href="class.zmqpollexception.php">ZMQPollException</a> — The ZMQPollException class</li><li><a href="class.zmqdevice.php">ZMQDevice</a> — The ZMQDevice class</li><li><a href="class.zmqdeviceexception.php">ZMQDeviceException</a> — The ZMQDeviceException class</li></ul></li><li><a href="book.zookeeper.php">ZooKeeper</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="zookeeper.setup.php">Installing/Configuring</a></li><li><a href="ref.zookeeper.php">ZooKeeper Functions</a></li><li><a href="class.zookeeper.php">Zookeeper</a> — The Zookeeper class</li><li><a href="class.zookeeperconfig.php">ZookeeperConfig</a> — The ZookeeperConfig class</li><li><a href="class.zookeeperexception.php">ZookeeperException</a> — The ZookeeperException class</li><li><a href="class.zookeeperauthenticationexception.php">ZookeeperAuthenticationException</a> — The ZookeeperAuthenticationException class</li><li><a href="class.zookeeperconnectionexception.php">ZookeeperConnectionException</a> — The ZookeeperConnectionException class</li><li><a href="class.zookeepermarshallingexception.php">ZookeeperMarshallingException</a> — The ZookeeperMarshallingException class</li><li><a href="class.zookeepernonodeexception.php">ZookeeperNoNodeException</a> — The ZookeeperNoNodeException class</li><li><a href="class.zookeeperoperationtimeoutexception.php">ZookeeperOperationTimeoutException</a> — The ZookeeperOperationTimeoutException class</li><li><a href="class.zookeepersessionexception.php">ZookeeperSessionException</a> — The ZookeeperSessionException class</li></ul></li></ul></div><?php manual_footer($setup); ?>