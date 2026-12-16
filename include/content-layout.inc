<?php
/**
 * The generic content layout of the current design:
 * - a top title band
 * - a left-side body column (top-side, on smaller devices)
 * - an optional sidebar (right-side; below the body on smaller devices, or
 *   above it, collapsed, for a navigation sidebar like a table of contents)
 * 
 * Contents of this layout are styled by /styles/content.css.
 * 
 * Pages opt in to using this version by passing a param to site_header:
 * 
 * site_header($title, ['layout' => 'content'])
 *
 * Sidebars are passed to site_header() too:
 *
 * site_header($title, ['layout' => 'content', 'sidebar' => $html])
 * site_header($title, ['layout' => 'content', 'sidebar' => $html, 'sidebar_type' => 'nav'])
 *
 * (Passing 'sidebar' to site_footer() still works, but is deprecated.)
 */

function content_layout_open(string $title, string $sidebar = '', string $sidebarType = ''): void
{
    $title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8', false);
?>
  <div class="content-page">
    <header class="page-header">
      <div class="container">
        <h1 class="page-title"><?= $title ?></h1>
      </div>
    </header>
    <div class="container page-layout">
<?php if ($sidebar !== '' && $sidebarType === 'nav'): ?>
      <nav class="page-sidebar page-sidebar-nav" aria-label="On this page">
        <details class="page-sidebar-toggle" open>
          <summary>On this page</summary>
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
