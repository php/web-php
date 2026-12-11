<?php
$_SERVER['BASE_PAGE'] = 'elephpant.php';
require_once __DIR__ . '/../include/prepend.inc';
site_header("ElePHPant", ["current" => "footer"]);
?>

<a id="copyright"></a>
<h1>ElePHPant</h1>

<p>
 The ElePHPant (/ˈɛl.əfˈpænt/) is the adorable mascot of the PHP project.
 It was designed by <a href="https://www.vincentpontier.com/elephpant/">Vincent Pontier</a>.
 It is <a href="https://commons.wikimedia.org/wiki/File:Webysther_20160423_-_Elephpant.svg">used</a> throughout the community.
</p>

<p>
 Occasionally, official stuffed toy elePHPants created by <a href="https://www.exakat.io/where-can-you-get-an-elephpant-php-elephant/">Damien Seguy</a> are available.
 You may have seen pictures all over the internet, at <a href="https://www.flickr.com/groups/elephpants/">Flickr</a>, at the bottom of the PHP homepage, etc.
</p>

<p>
  The oldest elePHPant alive is called Trisaieul, and he keeps leading his herd across many the vast savanna of PHP source code.
</p>

<p>
 <img src="images/logos/elephpant-running-78x48.gif" alt="Running ElePHPant">
 <img src="images/elephpant-trisaieul-544x410.png" alt="Portrait of Trisaieul, the first ElePHPant." style="display: block; max-width: 100%; height: auto; margin: 0 auto;">
</p>

<p>
 For more information on the PHP Group and the PHP project, please see <a href="/">the PHP homepage</a>.
</p>

<?php
// Print the common footer.
site_footer([
    'elephpants' => true,
]);
