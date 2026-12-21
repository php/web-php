<?php
include_once $_SERVER['DOCUMENT_ROOT'] . '/include/shared-manual.inc';
$TOC = array();
$TOC_DEPRECATED = array();
$PARENTS = array();
include_once dirname(__FILE__) ."/toc/funcref.inc";
$setup = array (
  'home' => 
  array (
    0 => 'index.php',
    1 => 'PHP Manual',
  ),
  'head' => 
  array (
    0 => 'UTF-8',
    1 => 'en',
  ),
  'this' => 
  array (
    0 => 'refs.basic.vartype.php',
    1 => 'Variable and Type Related Extensions',
    2 => 'Variable and Type Related Extensions',
  ),
  'up' => 
  array (
    0 => 'funcref.php',
    1 => 'Function Reference',
  ),
  'prev' => 
  array (
    0 => 'changelog.strings.php',
    1 => 'Changelog',
  ),
  'next' => 
  array (
    0 => 'book.array.php',
    1 => 'Arrays',
  ),
  'alternatives' => 
  array (
  ),
  'source' => 
  array (
    'lang' => 'en',
    'path' => 'manual.xml',
  ),
  'history' => 
  array (
  ),
  'extra_header_links' => 
  array (
    'rel' => 'alternate',
    'href' => '/manual/en/feeds/refs.basic.vartype.atom',
    'type' => 'application/atom+xml',
  ),
);
$setup["toc"] = $TOC;
$setup["toc_deprecated"] = $TOC_DEPRECATED;
$setup["parents"] = $PARENTS;
manual_setup($setup);

contributors($setup);

?>
<div id="refs.basic.vartype" class="set">
   <h1 class="title">Variable and Type Related Extensions</h1>
   







   






   







   





   







   







   







  <ul class="chunklist chunklist_set"><li><a href="book.array.php">Arrays</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="array.constants.php">Predefined Constants</a></li><li><a href="array.sorting.php">Sorting Arrays</a></li><li><a href="ref.array.php">Array Functions</a></li></ul></li><li><a href="book.classobj.php">Classes/Objects</a> — Class/Object Information<ul class="chunklist chunklist_set chunklist_children"><li><a href="classobj.examples.php">Examples</a></li><li><a href="ref.classobj.php">Classes/Object Functions</a></li></ul></li><li><a href="book.ctype.php">Ctype</a> — Character type checking<ul class="chunklist chunklist_set chunklist_children"><li><a href="ctype.setup.php">Installing/Configuring</a></li><li><a href="ref.ctype.php">Ctype Functions</a></li></ul></li><li><a href="book.filter.php">Filter</a> — Data Filtering<ul class="chunklist chunklist_set chunklist_children"><li><a href="filter.setup.php">Installing/Configuring</a></li><li><a href="filter.constants.php">Predefined Constants</a></li><li><a href="filter.examples.php">Examples</a></li><li><a href="ref.filter.php">Filter Functions</a></li><li><a href="class.filter-filterexception.php">Filter\FilterException</a> — The Filter\FilterException class</li><li><a href="class.filter-filterfailedexception.php">Filter\FilterFailedException</a> — The Filter\FilterFailedException class</li></ul></li><li><a href="book.funchand.php">Function Handling</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="ref.funchand.php">Function handling Functions</a></li></ul></li><li><a href="book.reflection.php">Reflection</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="reflection.examples.php">Examples</a></li><li><a href="reflection.extending.php">Extending</a></li><li><a href="class.reflection.php">Reflection</a> — The Reflection class</li><li><a href="class.reflectionclass.php">ReflectionClass</a> — The ReflectionClass class</li><li><a href="class.reflectionclassconstant.php">ReflectionClassConstant</a> — The ReflectionClassConstant class</li><li><a href="class.reflectionconstant.php">ReflectionConstant</a> — The ReflectionConstant class</li><li><a href="class.reflectionenum.php">ReflectionEnum</a> — The ReflectionEnum class</li><li><a href="class.reflectionenumunitcase.php">ReflectionEnumUnitCase</a> — The ReflectionEnumUnitCase class</li><li><a href="class.reflectionenumbackedcase.php">ReflectionEnumBackedCase</a> — The ReflectionEnumBackedCase class</li><li><a href="class.reflectionzendextension.php">ReflectionZendExtension</a> — The ReflectionZendExtension class</li><li><a href="class.reflectionextension.php">ReflectionExtension</a> — The ReflectionExtension class</li><li><a href="class.reflectionfunction.php">ReflectionFunction</a> — The ReflectionFunction class</li><li><a href="class.reflectionfunctionabstract.php">ReflectionFunctionAbstract</a> — The ReflectionFunctionAbstract class</li><li><a href="class.reflectionmethod.php">ReflectionMethod</a> — The ReflectionMethod class</li><li><a href="class.reflectionnamedtype.php">ReflectionNamedType</a> — The ReflectionNamedType class</li><li><a href="class.reflectionobject.php">ReflectionObject</a> — The ReflectionObject class</li><li><a href="class.reflectionparameter.php">ReflectionParameter</a> — The ReflectionParameter class</li><li><a href="class.reflectionproperty.php">ReflectionProperty</a> — The ReflectionProperty class</li><li><a href="class.reflectiontype.php">ReflectionType</a> — The ReflectionType class</li><li><a href="class.reflectionuniontype.php">ReflectionUnionType</a> — The ReflectionUnionType class</li><li><a href="class.reflectiongenerator.php">ReflectionGenerator</a> — The ReflectionGenerator class</li><li><a href="class.reflectionfiber.php">ReflectionFiber</a> — The ReflectionFiber class</li><li><a href="class.reflectionintersectiontype.php">ReflectionIntersectionType</a> — The ReflectionIntersectionType class</li><li><a href="class.reflectionreference.php">ReflectionReference</a> — The ReflectionReference class</li><li><a href="class.reflectionattribute.php">ReflectionAttribute</a> — The ReflectionAttribute class</li><li><a href="class.reflector.php">Reflector</a> — The Reflector interface</li><li><a href="class.reflectionexception.php">ReflectionException</a> — The ReflectionException class</li><li><a href="enum.propertyhooktype.php">PropertyHookType</a> — The PropertyHookType Enum</li></ul></li><li><a href="book.var.php">Variable handling</a><ul class="chunklist chunklist_set chunklist_children"><li><a href="var.setup.php">Installing/Configuring</a></li><li><a href="ref.var.php">Variable handling Functions</a></li></ul></li></ul></div><?php manual_footer($setup); ?>