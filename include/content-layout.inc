<?php
/**
 * The generic content layout of the 2026 design:
 * - a top title band
 * - a left-side body column (top-side, on smaller devices)
 * - an optional sidebar
 * 
 * Contents of this layout are styled by /styles/content.css.
 * 
 * Pages opt in to using this version by passing a param to site_header:
 * 
 * site_header($title, ['layout' => 'content'])
 */

function content_layout_open(string $title): void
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
      <main id="main" class="content">
<?php
}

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
