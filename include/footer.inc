<?php

if (site_layout() === 'content') {
    // Deprecated: content layout pages pass 'sidebar' to site_header().
    content_layout_close($config['sidebar'] ?? '');
}

// Render the shared footer on every page unless the caller opts out with
// 'footer' => false.
//
// 'footer_credit' optionally supplies extra markup for the footer's credit row.
if (($config['footer'] ?? true) !== false) {
    echo fancy_footer($config['footer_credit'] ?? '');
}

require __DIR__ . "/search-modal.inc";
?>
</body>
</html>
