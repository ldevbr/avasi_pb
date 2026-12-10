{{-- Inside the editor preview iframe: click selects a block, links do not navigate. --}}
<style>
    [data-pb-block] { cursor: pointer; }
    [data-pb-block]:hover { outline: 2px dashed rgb(99 102 241 / 0.6); outline-offset: -2px; }
    [data-pb-block].pb-selected { outline: 2px solid rgb(79 70 229); outline-offset: -2px; }
    [data-pb-block].pb-selected::before {
        content: attr(data-pb-label); position: absolute; top: 0; left: 0; z-index: 50;
        padding: 3px 8px; background: rgb(79 70 229); color: #fff; font: 600 11px/1.4 system-ui, sans-serif;
    }
</style>
<script>
    document.addEventListener('click', function (event) {
        var block = event.target.closest('[data-pb-block]');
        event.preventDefault();
        if (block) {
            window.parent.postMessage({ type: 'pb-select', block: block.dataset.pbBlock }, window.location.origin);
        }
    }, true);
    function pbHighlight(id) {
        document.querySelectorAll('.pb-selected').forEach(function (el) { el.classList.remove('pb-selected'); });
        var el = id ? document.querySelector('[data-pb-block="' + CSS.escape(id) + '"]') : null;
        if (el) { el.classList.add('pb-selected'); }
        return el;
    }
    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin || ! event.data || event.data.type !== 'pb-highlight') { return; }
        var el = pbHighlight(event.data.block);
        if (el && event.data.scroll) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
    document.addEventListener('DOMContentLoaded', function () {
        pbHighlight(@json($selectedBlockId));
    });
</script>
