{{-- Public form behavior: keeps UTMs, anticipates hide/require rules, submits with fetch and shows the server answer. --}}
<script>
(function () {
    var UTM = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
    var params = new URLSearchParams(window.location.search);
    var stored = {};
    try { stored = JSON.parse(sessionStorage.getItem('pb_utm') || '{}'); } catch (e) {}
    UTM.forEach(function (key) { if (params.get(key)) { stored[key] = params.get(key); } });
    try { sessionStorage.setItem('pb_utm', JSON.stringify(stored)); } catch (e) {}

    function value(form, source) {
        var parts = source.split(':');
        if (parts[0] === 'utm') { return stored[parts[1]] || ''; }
        var inputs = form.querySelectorAll('[name="' + parts[1] + '"], [name="' + parts[1] + '[]"]');
        var values = [];
        inputs.forEach(function (input) {
            if ((input.type === 'checkbox' || input.type === 'radio')) { if (input.checked) { values.push(input.value); } }
            else { values.push(input.value); }
        });
        return values.join(',');
    }
    function compare(actual, operator, expected) {
        actual = String(actual || '').trim().toLowerCase();
        expected = String(expected || '').trim().toLowerCase();
        switch (operator) {
            case 'equals': return actual === expected;
            case 'not_equals': return actual !== expected;
            case 'contains': return expected !== '' && actual.indexOf(expected) !== -1;
            case 'not_contains': return expected === '' || actual.indexOf(expected) === -1;
            case 'starts_with': return expected !== '' && actual.indexOf(expected) === 0;
            case 'not_starts_with': return expected === '' || actual.indexOf(expected) !== 0;
            case 'empty': return actual === '';
            case 'not_empty': return actual !== '';
        }
        return false;
    }
    function applyRules(form, rules) {
        var hidden = {}, required = {};
        rules.forEach(function (rule) {
            var results = rule.conditions.map(function (c) { return compare(value(form, c.source), c.operator, c.value); });
            var ok = results.length > 0 && (rule.match === 'any' ? results.indexOf(true) !== -1 : results.indexOf(false) === -1);
            if (! ok) { return; }
            rule.actions.forEach(function (a) { (a.type === 'hide_field' ? hidden : required)[a.value] = true; });
        });
        form.querySelectorAll('[data-pb-field]').forEach(function (wrapper) {
            var key = wrapper.getAttribute('data-pb-field');
            wrapper.style.display = hidden[key] ? 'none' : '';
            wrapper.querySelectorAll('input, select, textarea').forEach(function (input) {
                if (input.dataset.pbRequired === undefined) { input.dataset.pbRequired = input.required ? '1' : '0'; }
                input.required = ! hidden[key] && (input.dataset.pbRequired === '1' || !! required[key]);
            });
        });
    }
    function show(form, message, ok) {
        var box = form.querySelector('[data-pb-message]');
        if (! box) { return; }
        box.textContent = message || '';
        box.classList.toggle('hidden', ! message);
        box.style.background = ok ? 'rgb(220 252 231)' : 'rgb(254 226 226)';
        box.style.color = ok ? 'rgb(21 128 61)' : 'rgb(185 28 28)';
    }
    document.querySelectorAll('form[data-pb-form]').forEach(function (form) {
        var rules = [];
        try { rules = JSON.parse(form.getAttribute('data-pb-rules') || '[]'); } catch (e) {}
        applyRules(form, rules);
        form.addEventListener('input', function () { applyRules(form, rules); });
        form.addEventListener('change', function () { applyRules(form, rules); });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var button = form.querySelector('[type="submit"]');
            var data = new FormData(form);
            Object.keys(stored).forEach(function (key) { data.set(key, stored[key]); });
            form.querySelectorAll('[data-pb-error]').forEach(function (p) { p.textContent = ''; p.classList.add('hidden'); });
            show(form, '', true);
            if (button) { button.disabled = true; }
            fetch(form.action, { method: 'POST', body: data, headers: { 'Accept': 'application/json' } })
                .then(function (response) { return response.json().then(function (body) { return { code: response.status, body: body }; }); })
                .then(function (result) {
                    var body = result.body || {};
                    if (body.status === 'invalid') {
                        Object.keys(body.errors || {}).forEach(function (key) {
                            var wrapper = form.querySelector('[data-pb-field="' + key.split('.')[0] + '"]');
                            var p = wrapper && wrapper.querySelector('[data-pb-error]');
                            if (p) { p.textContent = body.errors[key][0]; p.classList.remove('hidden'); }
                        });
                    } else if (body.status === 'accepted') {
                        if (body.redirect) { window.location.href = body.redirect; return; }
                        form.reset(); applyRules(form, rules);
                        show(form, body.message, true);
                    } else if (body.status === 'blocked') {
                        show(form, body.message, false);
                    } else {
                        show(form, @json(__('forms.public.error')), false);
                    }
                })
                .catch(function () { show(form, @json(__('forms.public.error')), false); })
                .finally(function () { if (button) { button.disabled = false; } });
        });
    });
})();
</script>
