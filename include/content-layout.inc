<?php
/**
 * The site's standard page layout:
 * - a top title band
 * - a left-side body column (top-side, on smaller devices)
 * - an optional sidebar (right-side; below the body on smaller devices, or
 *   above it, collapsed, for a navigation sidebar like a table of contents)
 *
 * Contents of this layout are styled by /styles/content.css.
 *
 * site_header() uses it unless a page renders its own layout (e.g. the home
 * page and release pages):
 *
 * site_header($title, ['layout' => 'custom'])
 *
 * Sidebars are passed to site_header() too:
 *
 * site_header($title, ['sidebar' => $html])
 * site_header($title, ['sidebar' => $html, 'sidebar_type' => 'nav'])
 * site_header($title, [..., 'sidebar_type' => 'nav', 'sidebar_label' => 'Archives by year'])
 *
 * (Passing 'sidebar' to site_footer() still works, but is deprecated.)
 */

/**
 * @param array<string, mixed> $config site_header()'s config: 'sidebar',
 *   'sidebar_type', 'sidebar_label', 'breadcrumbs' (a list of ['title' => ...,
 *   'link' => ...], shown above the title), 'pager' (links to the previous and
 *   next pages, as ['prev' => ['title' => ..., 'link' => ...], 'next' => ...],
 *   shown across from the breadcrumbs) and 'page_title' (false to leave the
 *   title out of the band, for pages whose body starts with its own, like the
 *   manual).
 */
function content_layout_open(string $title, array $config = []): void
{
    $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8', false);
    $sidebar = $config['sidebar'] ?? '';
    $sidebarType = $config['sidebar_type'] ?? '';
    $sidebarLabel = htmlspecialchars(($config['sidebar_label'] ?? '') ?: 'On this page', ENT_QUOTES, 'UTF-8', false);
    $breadcrumbs = $config['breadcrumbs'] ?? [];
    $pager = array_filter($config['pager'] ?? []);
    $showTitle = ($config['page_title'] ?? true) !== false;
?>
  <div class="content-page">
<?php if ($breadcrumbs || $pager || $showTitle): ?>
    <header class="page-header<?= $showTitle ? '' : ' page-header--compact' ?>">
      <div class="container">
<?php if ($breadcrumbs || $pager): ?>
        <div class="page-header__bar">
<?php if ($breadcrumbs): ?>
          <nav class="breadcrumbs" aria-label="Breadcrumbs">
            <ol>
<?php foreach ($breadcrumbs as $crumb): ?>
              <li><a href="<?= htmlspecialchars($crumb['link'], ENT_QUOTES, 'UTF-8', false) ?>"><?= $crumb['title'] ?></a></li>
<?php endforeach; ?>
            </ol>
          </nav>
<?php endif; ?>
<?php if ($pager): ?>
          <nav class="page-pager" aria-label="Previous and next pages">
<?php if (isset($pager['prev'])): ?>
            <a href="<?= htmlspecialchars($pager['prev']['link'], ENT_QUOTES, 'UTF-8', false) ?>" rel="prev">« <?= $pager['prev']['title'] ?></a>
<?php endif; ?>
<?php if (isset($pager['next'])): ?>
            <a href="<?= htmlspecialchars($pager['next']['link'], ENT_QUOTES, 'UTF-8', false) ?>" rel="next"><?= $pager['next']['title'] ?> »</a>
<?php endif; ?>
          </nav>
<?php endif; ?>
        </div>
<?php endif; ?>
<?php if ($showTitle): ?>
        <h1 class="page-title"><?= $title ?></h1>
<?php endif; ?>
      </div>
    </header>
<?php endif; ?>
    <div class="container page-layout">
<?php if ($sidebar !== '' && $sidebarType === 'nav'): ?>
      <nav class="page-sidebar page-sidebar-nav" aria-label="<?= $sidebarLabel ?>">
        <details class="page-sidebar-toggle" open>
          <summary><?= $sidebarLabel ?></summary>
          <div class="page-sidebar-body">
            <?= $sidebar ?>
          </div>
        </details>
      </nav>
      <script>
        // Collapsed by default on smaller devices; always open beside the body.
        (() => {
          const details = document.currentScript.previousElementSibling.querySelector('details');
          const wide = window.matchMedia('(min-width: 64rem)');
          const sync = () => { details.open = wide.matches; };
          sync();
          wide.addEventListener('change', sync);
        })();
      </script>
<?php elseif ($sidebar !== ''): ?>
      <aside class="page-sidebar">
        <?= $sidebar ?>
      </aside>
<?php endif; ?>
      <main id="main" class="content">
<?php
}

/**
 * @param string $sidebar Deprecated: pass 'sidebar' to site_header() instead.
 */
function content_layout_close(string $sidebar = ''): void
{
?>
      </main>
<?php if ($sidebar !== ''): ?>
      <aside class="page-sidebar">
        <?= $sidebar ?>
      </aside>
<?php endif; ?>
    </div>
  </div>
<?php
}
