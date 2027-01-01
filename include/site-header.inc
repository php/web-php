<?php
/**
 * The site header, rendered by header.inc.
 * Styled by /styles/components.css; /js/site-header.js wires up the theme
 * switcher, search, mobile menu and language switcher.
 *
 * The nav item with an image is the current release's logo, drawn inline from
 * include/svg/releases/ (named after the image) so it can follow the theme.
 *
 * Optional site_header() options:
 *   'language_switcher' list of ['name' => ..., 'url' => ..., 'selected' => bool];
 *                       the switcher only shows on pages that have translations.
 */

/** @var array<string, mixed> $config */
$languages = $config['language_switcher'] ?? [];

$navItems = get_nav_items();
$navLabel = fn ($item) => $item->image === null
    ? $item->name
    : site_svg('releases/' . basename($item->image, '.svg'), ['class' => 'release-logo', 'role' => 'img', 'aria-label' => $item->name]);
?>
  <a href="#main" class="skip-link">Skip to content</a>
  <header class="site-header">
    <div class="site-header__bar">
      <div class="site-header__brand">
        <a href="/" aria-label="PHP homepage"><?= site_icon('logos/php-mark', 'site-header__logo') ?></a>
      </div>
      <nav aria-label="Main navigation" class="site-header__nav">
<?php foreach ($navItems as $item): ?>
        <a href="<?= $item->href ?>"><?= $navLabel($item) ?></a>
<?php endforeach; ?>
      </nav>
      <div class="site-header__actions">
<?php if ($languages): ?>
        <label for="language-switcher" class="sr-only">Language</label>
        <div class="language-select">
          <select id="language-switcher" class="language-select__control" data-language-switcher>
<?php foreach ($languages as $language): ?>
            <option value="<?= htmlspecialchars($language['url']) ?>"<?= $language['selected'] ? ' selected' : '' ?>><?= htmlspecialchars($language['name']) ?></option>
<?php endforeach; ?>
          </select>
          <?= site_icon('chevron-down', 'icon language-select__chevron') ?>
        </div>
<?php endif; ?>
        <a href="/lookup-form.php" aria-label="Search docs" class="icon-button" data-search-fallback>
          <?= site_icon('search', 'icon-button__icon') ?>
        </a>
        <button type="button" id="navbar__search-button" aria-label="Search docs" class="icon-button" hidden>
          <?= site_icon('search', 'icon-button__icon') ?>
        </button>
        <button type="button" data-theme-toggle data-theme="system" aria-label="Theme: system. Switch to light" title="Theme: system. Switch to light" class="icon-button">
          <?= site_icon('sun', 'icon-button__icon theme-icon theme-icon--light') ?><?= site_icon('moon', 'icon-button__icon theme-icon theme-icon--dark') ?><?= site_icon('half-circle', 'icon-button__icon theme-icon theme-icon--system') ?>
        </button>
        <a href="/menu.php" aria-label="Menu" class="icon-button site-header__menu-toggle" data-menu-fallback>
          <svg viewBox="0 0 24 24" class="icon-button__icon menu-icon" fill="none" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </a>
        <button type="button" data-menu-toggle aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu" class="icon-button site-header__menu-toggle" hidden>
          <svg viewBox="0 0 24 24" class="icon-button__icon menu-icon menu-icon--open" fill="none" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          <svg viewBox="0 0 24 24" class="icon-button__icon menu-icon menu-icon--close" fill="none" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
    </div>
    <nav id="mobile-menu" aria-label="Mobile navigation" hidden class="mobile-menu">
<?php foreach ($navItems as $item): ?>
      <a href="<?= $item->href ?>"><?= $navLabel($item) ?></a>
<?php endforeach; ?>
    </nav>
  </header>
<?php if (!empty($config["headsup"])): ?>
  <div class="headsup"><?= $config["headsup"] ?></div>
<?php endif; ?>
