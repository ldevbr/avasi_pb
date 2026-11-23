/**
 * Extra horizontal scroll bar at the TOP of Filament tables.
 *
 * Filament only offers horizontal scrolling at the bottom of
 * `.fi-ta-content-ctn`. The bar element (`.table-scroll-top`) is NOT created
 * here: it is rendered by the server for every table via
 * `TablesRenderHook::TOOLBAR_AFTER` (see resources/views/filament/partials/
 * table-scroll-bar.blade.php). That keeps Livewire's DOM morphing intact, since
 * a node that only exists in the live DOM, never in the server HTML, gets
 * paired with the wrong sibling on the next commit and removes the real table
 * content.
 *
 * This script only WIRES the existing bar: it never creates, moves, clones or
 * removes nodes inside the Livewire tree. It links each bar to the
 * `.fi-ta-content-ctn` of the same table, syncs `scrollLeft` both ways and
 * recomputes width/visibility after every Livewire commit and on resize. Wiring
 * is idempotent (flagged in `dataset.wired`).
 */

const BAR_SELECTOR = '.table-scroll-top';
const CONTENT_SELECTOR = '.fi-ta-content-ctn';
const TABLE_CTN_SELECTOR = '.fi-ta-ctn';

function updateBar(bar, content) {
    const spacer = bar.firstElementChild;
    const overflow = content.scrollWidth - content.clientWidth;

    spacer.style.width = `${content.scrollWidth}px`;
    bar.style.display = overflow > 1 ? 'block' : 'none';
}

function wireBar(bar, content) {
    let isSyncingFromBar = false;
    let isSyncingFromContent = false;

    bar.addEventListener('scroll', () => {
        if (isSyncingFromContent) {
            return;
        }

        isSyncingFromBar = true;
        content.scrollLeft = bar.scrollLeft;
        isSyncingFromBar = false;
    });

    content.addEventListener('scroll', () => {
        if (isSyncingFromBar) {
            return;
        }

        isSyncingFromContent = true;
        bar.scrollLeft = content.scrollLeft;
        isSyncingFromContent = false;
    });

    const resizeObserver = new ResizeObserver(() => updateBar(bar, content));
    resizeObserver.observe(content);

    bar.dataset.wired = '1';
}

function scanAndSync() {
    document.querySelectorAll(BAR_SELECTOR).forEach((bar) => {
        const content = bar.closest(TABLE_CTN_SELECTOR)?.querySelector(CONTENT_SELECTOR);

        if (!content) {
            bar.style.display = 'none';

            return;
        }

        if (bar.dataset.wired !== '1') {
            wireBar(bar, content);
        }

        updateBar(bar, content);
    });
}

let isLivewireHooked = false;

function hookLivewire() {
    if (isLivewireHooked || !window.Livewire) {
        return;
    }

    isLivewireHooked = true;

    window.Livewire.hook('commit', ({ succeed }) => {
        succeed(() => requestAnimationFrame(scanAndSync));
    });
}

scanAndSync();
hookLivewire();

document.addEventListener('livewire:init', hookLivewire);
document.addEventListener('livewire:navigated', scanAndSync);
