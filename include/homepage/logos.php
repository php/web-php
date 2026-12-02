<?php

/*
 * The "Powered by PHP" logo wall.
 *
 * Every logo needs to have some form of public attachment to PHP, whether
 * it's a talk, a reference from a leader, a case study, or other public
 * reputable sign.
 *
 * `story` summarizes that for the tooltip and screen readers.
 * `source` is the public evidence behind `story`; it is kept here for
 *     justification only and is not linked from the page.
 * `width` sizes the mark below the 640px breakpoint;
 *     above the 640px breakpoint, `width_sm` and `height_sm` bound it (the mark scales to fit).
 * `wordmark` is shown beside the mark above 640px.
 * `full` is a full-width logo that replaces the mark above 640px, sized by
 *     `full_width` and, optionally, bounded by `full_height`.
 */
return [
    [
        'name' => 'Nike',
        'story' => 'about.nike.com runs on Twill',
        'source' => 'https://area17.com/clients/nike',
        'icon' => 'nike',
        'width' => '2.5rem',
        'width_sm' => '3.5rem',
        'height_sm' => '1.25rem',
    ],
    [
        'name' => 'NASA',
        'story' => 'nasa.gov and NASA Science run on WordPress; NASA uses MediaWiki',
        'source' => 'https://lonerockpoint.com/work/nasa-flagship-wordpress/',
        'icon' => 'nasa',
        'width' => '3.25rem',
        'width_sm' => '5rem',
        'height_sm' => '1.25rem',
    ],
    [
        'name' => 'The New York Times',
        'story' => 'Built with WordPress and Twill',
        'source' => 'https://wordpress.org/showcase/the-new-york-times-company/',
        'icon' => 'new-york-times-t',
        'width' => '1.125rem',
        'full' => 'new-york-times',
        'full_width' => '8rem',
        'full_height' => '1.5rem',
    ],
    [
        'name' => 'Zillow',
        'story' => 'Aryeo, a Zillow company, is built on Laravel',
        'source' => 'https://github.com/AryeoHQ',
        'icon' => 'zillow',
        'width' => '1.25rem',
        'full' => 'zillow-full',
        'full_width' => '5.5rem',
    ],
    [
        'name' => 'Asana',
        'story' => 'Marketing website runs on Statamic',
        'source' => 'https://blog.asana.com/2014/02/scaling-asana-com/',
        'icon' => 'asana',
        'width' => '1.25rem',
        'full' => 'asana-full',
        'full_width' => '6rem',
    ],
    [
        'name' => 'PlayStation',
        'story' => 'PlayStation Blog runs on WordPress',
        'source' => 'https://wordpress.org/showcase/playstationblog/',
        'icon' => 'playstation',
        'width' => '1.5rem',
        'full' => 'playstation-full',
        'full_width' => '7.5rem',
    ],
    [
        'name' => 'DHL',
        'story' => 'DHL eCommerce website runs on Drupal',
        'source' => 'https://www.dhlecommerce.nl/en/business/knowledge-platform/dhl-blog/multiple-prizes-dhl-website',
        'icon' => 'dhl',
        'width' => '3.5rem',
        'width_sm' => '6rem',
        'height_sm' => '1rem',
    ],
    [
        'name' => 'Etsy',
        'story' => 'Marketplace engineering built with PHP',
        'source' => 'https://careers.etsy.com/engineering',
        'icon' => 'etsy',
        'width' => '2.25rem',
        'width_sm' => '3.25rem',
        'height_sm' => '1.5rem',
    ],
    [
        'name' => 'Marvel',
        'story' => 'MARVEL Strike Force website runs on Twill',
        'source' => 'https://twillcms.com/made',
        'icon' => 'marvel',
        'width' => '3rem',
        'width_sm' => '4.25rem',
        'height_sm' => '1.5rem',
    ],
    [
        'name' => 'Der Spiegel',
        'story' => 'Built on Statamic',
        'source' => 'https://statamic.com/showcase/der-spiegel',
        'icon' => 'der-spiegel',
        'width' => '4rem',
        'width_sm' => '7rem',
    ],
    [
        'name' => 'BetterHelp',
        'story' => 'Migrating a large PHP application to Laravel',
        'source' => 'https://laravel.com/blog/evolving-legacy-at-scale-the-artisan-of-the-day-is-sara-bine',
        'icon' => 'betterhelp',
        'width' => '2.25rem',
        'full' => 'betterhelp-full',
        'full_width' => '7.5rem',
    ],
    [
        'name' => 'Wikipedia',
        'story' => 'Built on MediaWiki, a PHP application',
        'source' => 'https://www.mediawiki.org/wiki/PHP',
        'icon' => 'wikipedia',
        'width' => '1.5rem',
        'full' => 'wikipedia-full',
        'full_width' => '7.5rem',
    ],
];
