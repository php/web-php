/*
 * Copy buttons
 *
 * Copy code:
 * A <button data-copy-code aria-label="..."> inside an element marked
 * `data-copy-scope` copies the first <pre><code> in that scope, skipping
 * any inside a nested `data-copy-scope`. Elements marked `data-copy-ignore`
 * inside the <code> are left out of the copy. A button outside its scope can
 * name it instead with `data-copy-target="<scope id>"`.
 *
 * Copy text:
 * A <button data-copy-text="..."> copies that text (e.g. sha256 checksums).
 *
 * Buttons whose contents are plain text change to "Copied" for a moment after
 * activation; all buttons get the `data-copied` attribute for CSS to hook into.
 */
(() => {
    const RESET_AFTER = 2500;
    let status;

    // For announcing to screen readers
    document.addEventListener('DOMContentLoaded', statusRegion);

    function statusRegion() {
        if (!status) {
            status = document.createElement('p');
            status.setAttribute('role', 'status');
            status.className = 'sr-only';
            document.body.append(status);
        }

        return status;
    }

    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-copy-code], [data-copy-text]');

        if (!button) {
            return;
        }

        const isText = button.hasAttribute('data-copy-text');
        const code = isText ? null : scopedCode(button);

        if (!isText && !code) {
            return;
        }

        // A button with only text in it (no icon) shows the result in that text.
        const hasTextLabel = button.childElementCount === 0 && button.textContent.trim() !== '';

        button.dataset.originalLabel ??= button.getAttribute('aria-label') ?? '';
        button.dataset.originalTitle ??= button.title;
        if (hasTextLabel) {
            button.dataset.originalText ??= button.textContent;
        }
        clearTimeout(Number(button.dataset.resetTimer));
        statusRegion().textContent = '';

        try {
            await navigator.clipboard.writeText(isText ? button.dataset.copyText : copyText(code));
            button.dataset.copied = '';
            setLabel(button, 'Copied!');
            if (hasTextLabel) {
                button.textContent = 'Copied';
            }
            status.textContent = isText ? 'Copied to clipboard.' : 'Code copied to clipboard.';
        } catch {
            if (code) {
                const range = document.createRange();

                range.selectNodeContents(code);
                window.getSelection().removeAllRanges();
                window.getSelection().addRange(range);
                setLabel(button, 'Code selected; use your keyboard to copy');
                status.textContent = 'Clipboard unavailable. Code selected; use your keyboard to copy.';
            } else {
                setLabel(button, 'Clipboard unavailable');
                status.textContent = 'Clipboard unavailable.';
            }
        }

        button.dataset.resetTimer = String(setTimeout(() => {
            delete button.dataset.copied;
            button.setAttribute('aria-label', button.dataset.originalLabel);
            button.title = button.dataset.originalTitle;
            if (hasTextLabel) {
                button.textContent = button.dataset.originalText;
            }
        }, RESET_AFTER));
    });

    function scopedCode(button) {
        const scope = button.dataset.copyTarget
            ? document.getElementById(button.dataset.copyTarget)
            : button.closest('[data-copy-scope]');

        return [...(scope?.querySelectorAll('pre code') ?? [])]
            .find((element) => element.closest('[data-copy-scope]') === scope);
    }

    function copyText(code) {
        const copy = code.cloneNode(true);

        copy.querySelectorAll('[data-copy-ignore]').forEach((element) => element.remove());

        return copy.textContent;
    }

    function setLabel(button, label) {
        button.setAttribute('aria-label', label);
        button.title = label;
    }
})();
