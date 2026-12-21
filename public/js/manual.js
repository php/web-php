/*
 * Manual pages: heading anchors, links from parameters to their descriptions,
 * user note voting and the "Run code" buttons on interactive examples.
 */
document.addEventListener('DOMContentLoaded', () => {
    const content = document.getElementById('main');
    if (!content) {
        return;
    }

    // A "¶" link on each section heading, to its section (or itself).
    content.querySelectorAll('div[id] > :is(h1, h2, h3, h4), :is(h1, h2, h3, h4)[id]').forEach((heading) => {
        const id = heading.id || heading.parentElement.id;
        if (heading.querySelector('.genanchor')) {
            return;
        }
        const anchor = document.createElement('a');
        anchor.className = 'genanchor';
        anchor.href = `#${id}`;
        anchor.textContent = ' ¶';
        heading.append(anchor);
    });

    // Parameters mentioned in the text scroll to their description.
    const parameterDescriptions = [...content.querySelectorAll(':is(.parameters, .options) dt .parameter')];
    content.querySelectorAll('.refentry code.parameter').forEach((parameter) => {
        const name = parameter.textContent.replace(/^&?(\.\.\.)?\$?/, '').trim();
        const description = parameterDescriptions.find((dt) => dt !== parameter && dt.textContent.trim() === name);
        if (!description) {
            return;
        }
        parameter.classList.add('parameter--linked');
        parameter.addEventListener('click', () => {
            description.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    // Label each table cell with its column's heading, for the stacked layout
    // tables get on mobile. (The last header row has one heading per column,
    // spans aside; empty cells are marked so the layout can drop them.)
    content.querySelectorAll('table.doctable').forEach((table) => {
        const headerRow = table.querySelector('thead tr:last-child');
        if (!headerRow) {
            return;
        }
        const headings = [...headerRow.cells].flatMap((th) => Array(th.colSpan).fill(th.textContent.trim()));
        table.querySelectorAll('tbody tr').forEach((row) => {
            let column = 0;
            [...row.cells].forEach((cell) => {
                if (headings[column]) {
                    cell.dataset.label = headings[column];
                }
                if (!cell.textContent.trim() && !cell.querySelector('img, svg')) {
                    cell.classList.add('empty');
                }
                column += cell.colSpan;
            });
        });
    });

    scrollSidebarToCurrent();
    initUserNotes();
    initShortcuts(content);

    if (content.querySelector('.phpcode.annotation-interactive')) {
        import('/js/interactive-examples.js');
    }
});

/*
 * Keyboard shortcuts: "?" lists them, and "g s" searches this page's
 * headings and links. ("/" searches the docs; that's js/search.js.)
 */
function initShortcuts(content) {
    const help = createDialog('shortcuts-dialog', 'Keyboard shortcuts', `
        <dl class="shortcuts-dialog__list">
            <dt><kbd>?</kbd></dt><dd>Show this help</dd>
            <dt><kbd>/</kbd></dt><dd>Search the docs</dd>
            <dt><kbd>g</kbd> <kbd>s</kbd></dt><dd>Search this page</dd>
            <dt><kbd>Esc</kbd></dt><dd>Close</dd>
        </dl>
    `);

    const pageSearch = createDialog('page-search', 'Search this page', `
        <input type="search" class="page-search__input" placeholder="Type to search this page" aria-label="Search this page" autocomplete="off" spellcheck="false">
        <ul class="page-search__results"></ul>
    `);
    const input = pageSearch.querySelector('.page-search__input');
    const results = pageSearch.querySelector('.page-search__results');

    // Headings first (they're the page's sections), then links, once each.
    const targets = [];
    const seen = new Set();
    content.querySelectorAll(':is(h1, h2, h3, h4)[id], div[id] > :is(h1, h2, h3, h4), a[href]:not(.genanchor)').forEach((element) => {
        const isLink = element.tagName === 'A';
        const href = isLink ? element.getAttribute('href') : `#${element.id || element.parentElement.id}`;
        const text = element.textContent.replace(/¶/g, '').replace(/\s+/g, ' ').trim();
        const key = `${href} ${text}`;
        if (text === '' || seen.has(key)) {
            return;
        }
        seen.add(key);
        targets.push({ href, text, isLink });
    });

    const render = () => {
        const query = input.value.trim().toLowerCase();
        const matches = query === ''
            ? targets.filter((target) => !target.isLink)
            : targets.filter((target) => target.text.toLowerCase().includes(query));
        results.replaceChildren(...matches.slice(0, 50).map((target) => {
            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = target.href;
            link.textContent = target.text;
            link.addEventListener('click', () => pageSearch.close());
            item.append(link);
            return item;
        }));
    };
    input.addEventListener('input', render);
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            results.querySelector('a')?.click();
        }
    });

    let lastKey = '';
    let lastKeyTime = 0;
    document.addEventListener('keydown', (event) => {
        const target = event.target;
        if (event.ctrlKey || event.metaKey || event.altKey
            || target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName)) {
            return;
        }

        if (event.key === '/' && help.open) {
            help.close();
            return;
        }

        if (event.key === '?') {
            event.preventDefault();
            help.open ? help.close() : help.showModal();
        } else if (event.key === 's' && lastKey === 'g' && event.timeStamp - lastKeyTime < 1000) {
            event.preventDefault();
            help.close();
            input.value = '';
            render();
            pageSearch.showModal();
            input.focus();
        }

        lastKey = event.key;
        lastKeyTime = event.timeStamp;
    });
}

/*
 * A long sidebar list scrolls on its own (on larger screens), so start it
 * with this page in view.
 */
function scrollSidebarToCurrent() {
    const current = document.querySelector('.page-sidebar-nav [aria-current="page"]');
    const list = current?.closest('.body');
    if (!list || list.scrollHeight <= list.clientHeight) {
        return;
    }
    // Scroll the list only (not the page, as scrollIntoView() would).
    const offset = current.getBoundingClientRect().top - list.getBoundingClientRect().top;
    list.scrollTop += offset - (list.clientHeight - current.offsetHeight) / 2;
}

function createDialog(className, title, body) {
    const dialog = document.createElement('dialog');
    dialog.className = `manual-dialog ${className}`;
    dialog.setAttribute('aria-label', title);
    dialog.innerHTML = `
        <div class="manual-dialog__header">
            <h2 class="manual-dialog__title">${title}</h2>
            <button type="button" class="manual-dialog__close" aria-label="Close">×</button>
        </div>
        <div class="manual-dialog__body">${body}</div>
    `;
    dialog.querySelector('.manual-dialog__close').addEventListener('click', () => dialog.close());
    // Close when clicking the backdrop (the dialog itself has no padding).
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    document.body.append(dialog);

    return dialog;
}

function initUserNotes() {
    const usernotes = document.getElementById('usernotes');
    if (!usernotes) {
        return;
    }

    // Notes start collapsed; open them when the URL points at one (or at the
    // section itself), then scroll it back into view.
    const toggle = usernotes.querySelector('.usernotes-toggle');
    const openForHash = () => {
        const id = decodeURIComponent(location.hash.slice(1));
        const target = id && document.getElementById(id);
        if (toggle && target && (target === usernotes || toggle.contains(target))) {
            toggle.open = true;
            target.scrollIntoView();
        }
    };
    openForHash();
    window.addEventListener('hashchange', openForHash);

    // Fade out notes the more they're voted down (to 35% at -5).
    usernotes.querySelectorAll('.note .tally').forEach((tally) => {
        const votes = parseInt(tally.textContent, 10);
        if (votes < 0) {
            const opacity = 0.35 + (Math.max(votes, -5) + 5) * 0.08;
            tally.closest('.note').style.setProperty('--note-opacity', opacity.toFixed(2));
        }
    });

    usernotes.addEventListener('click', async (event) => {
        const link = event.target.closest('a.usernotes-voteu, a.usernotes-voted');
        if (!link) {
            return;
        }
        event.preventDefault();

        const id = link.href.match(/\?id=(\d+)/)[1];
        const votes = link.closest('.votes');
        const tally = document.getElementById(`V${id}`);
        votes.classList.add('is-voting');

        try {
            const response = await fetch(link.href, {
                method: 'POST',
                headers: { 'X-Json': 'On' },
            });
            const data = await response.json();
            if (data.success) {
                tally.textContent = data.update;
                tally.title = 'Thank you for voting!';
                votes.classList.add('is-voted');
            } else {
                tally.title = data.msg ?? 'Error :(';
                votes.classList.add('is-failed');
            }
        } catch {
            tally.title = 'Something went wrong :(';
            votes.classList.add('is-failed');
        } finally {
            votes.classList.remove('is-voting');
        }
    });
}
