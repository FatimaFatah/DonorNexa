/* DonorNexa - client-side validation, live donor search and AJAX donor responses.
 * Server-side validation is always the source of truth; this only gives faster feedback. */
(function () {
    'use strict';

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var apiMeta = document.querySelector('meta[name="api-base"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    var apiBase = apiMeta ? apiMeta.getAttribute('content') : '';

    var RULES = {
        phone: { pattern: /^03\d{2}-\d{7}$/, message: 'Phone must be in the format 03XX-XXXXXXX.' },
        cnic:  { pattern: /^\d{5}-\d{7}-\d$/, message: 'CNIC must be in the format #####-#######-#.', optional: true }
    };

    function setError(input, message) {
        var id = 'err-' + input.name;
        var msg = document.getElementById(id);
        if (!message) {
            input.removeAttribute('aria-invalid');
            input.removeAttribute('aria-describedby');
            if (msg) { msg.remove(); }
            return;
        }
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', id);
        if (!msg) {
            msg = document.createElement('p');
            msg.id = id;
            msg.className = 'field-error';
            input.parentNode.appendChild(msg);
        }
        msg.textContent = message;
    }

    function validateInput(input) {
        var rule = RULES[input.name];
        if (rule && input.value.trim() !== '' && !rule.pattern.test(input.value.trim())) {
            setError(input, rule.message);
            return false;
        }
        if (input.type === 'password' && input.name === 'password' && input.value && input.value.length < 8) {
            setError(input, 'Password must be at least 8 characters.');
            return false;
        }
        if (input.name === 'confirm_password') {
            var pw = input.form.querySelector('input[name="password"]');
            if (pw && input.value && input.value !== pw.value) {
                setError(input, 'Passwords do not match.');
                return false;
            }
        }
        if (input.required && input.value.trim() === '' && input.type !== 'file') {
            setError(input, 'This field is required.');
            return false;
        }
        setError(input, '');
        return true;
    }

    /* ---------- Inline validation on forms with data-validate ---------- */
    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('blur', function (event) {
            if (event.target.matches('input, select, textarea')) { validateInput(event.target); }
        }, true);

        form.addEventListener('submit', function (event) {
            var ok = true;
            form.querySelectorAll('input, select, textarea').forEach(function (input) {
                if (!input.name || input.type === 'hidden') { return; }
                if (!validateInput(input)) { ok = false; }
            });
            if (!ok) {
                event.preventDefault();
                var first = form.querySelector('[aria-invalid="true"]');
                if (first) { first.focus(); }
            }
        });
    });

    /* ---------- Donor accept / decline without a page reload ---------- */
    document.querySelectorAll('form[data-respond]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.fetch || !apiBase) { return; } // fall back to normal POST
            event.preventDefault();

            var submitter = event.submitter;
            var body = new FormData(form);
            if (submitter && submitter.name) { body.set(submitter.name, submitter.value); }
            var action = body.get('action') || 'accept';
            body.set('action', action);

            var status = document.getElementById('respond-status');
            var row = form.closest('tr');

            fetch(apiBase + '/respond_match.php', {
                method: 'POST',
                headers: { 'X-CSRF-Token': csrfToken, 'Accept': 'application/json' },
                body: body,
                credentials: 'same-origin'
            })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
                .then(function (res) {
                    if (status) { status.textContent = res.body.message || 'Done.'; }
                    if (res.ok && row) {
                        var tag = row.querySelector('[data-status]');
                        if (tag) {
                            tag.textContent = res.body.status === 'accepted' ? 'Accepted' : 'Declined';
                            tag.className = 'tag tag-' + (res.body.status === 'accepted' ? 'accepted' : 'declined');
                        }
                        row.querySelectorAll('form[data-respond], .decline-box').forEach(function (el) { el.remove(); });
                    }
                })
                .catch(function () {
                    if (status) { status.textContent = 'Network error. Please try again.'; }
                });
        });
    });

    /* ---------- Admin live donor search (debounced) ---------- */
    var search = document.querySelector('[data-donor-search]');
    var results = document.getElementById('donor-results');

    if (search && results && apiBase) {
        var timer = null;
        var endpoint = apiBase + '/donor_search.php';

        function escapeHtml(text) {
            var div = document.createElement('div');
            div.textContent = text == null ? '' : String(text);
            return div.innerHTML;
        }

        function render(rows) {
            if (!rows.length) {
                results.innerHTML = '<p class="muted small">No donors found.</p>';
                return;
            }
            var html = '<table class="data-table"><thead><tr><th scope="col">Name</th><th scope="col">Blood</th><th scope="col">City</th><th scope="col">Phone</th><th scope="col">Status</th></tr></thead><tbody>';
            rows.forEach(function (r) {
                html += '<tr><td>' + escapeHtml(r.name) + '</td><td>' + escapeHtml(r.blood_group) +
                    '</td><td>' + escapeHtml(r.city_name) + '</td><td class="masked">' + escapeHtml(r.phone) +
                    '</td><td>' + escapeHtml(r.status) + '</td></tr>';
            });
            results.innerHTML = html + '</tbody></table>';
        }

        search.addEventListener('input', function () {
            clearTimeout(timer);
            var q = search.value.trim();
            if (q.length < 2) { results.innerHTML = ''; return; }
            timer = setTimeout(function () {
                fetch(endpoint + '?q=' + encodeURIComponent(q), { credentials: 'same-origin' })
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        if (j.ok) { render(j.data); }
                        else { results.innerHTML = '<p class="muted small">' + escapeHtml(j.error) + '</p>'; }
                    })
                    .catch(function () { results.innerHTML = '<p class="muted small">Search failed. Try again.</p>'; });
            }, 300);
        });
    }
    /* ---------- Status updates without a page reload (data-ajax forms) ----------
     * A form with data-ajax is posted with fetch(). The server answers with JSON:
     * { ok, message, row_id, html }. The element whose id is row_id is replaced by html,
     * so verify / block / close update in place. data-confirm asks before submitting. */
    var toast = document.getElementById('ajax-status');
    var toastTimer = null;

    function announce(message, ok) {
        if (!toast) { return; }
        toast.textContent = message;
        toast.className = 'toast ' + (ok ? 'toast-ok' : 'toast-error');
        toast.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.hidden = true; }, 4000);
    }

    function swapElement(id, html) {
        var old = document.getElementById(id);
        if (!old || !html) { return; }
        var template = document.createElement('template');
        template.innerHTML = html.trim();
        var fresh = template.content.firstElementChild;
        if (fresh) { old.replaceWith(fresh); }
    }

    function setBusy(form, busy) {
        form.setAttribute('aria-busy', busy ? 'true' : 'false');
        form.querySelectorAll('button').forEach(function (btn) { btn.disabled = busy; });
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form.matches || !form.matches('form[data-ajax]') || event.defaultPrevented) { return; }
        if (!window.fetch) { return; } // no JavaScript support: normal form post still works
        event.preventDefault();

        if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) { return; }

        var submitter = event.submitter;
        var body = new FormData(form);
        if (submitter && submitter.name) { body.set(submitter.name, submitter.value); }

        setBusy(form, true);

        fetch(form.getAttribute('action'), {
            method: 'POST',
            body: body,
            credentials: 'same-origin',
            headers: {
                'X-CSRF-Token': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (response) {
                return response.json()
                    .then(function (json) { return { ok: response.ok && json.ok, body: json }; })
                    .catch(function () { return { ok: false, body: { message: 'Unexpected server response.' } }; });
            })
            .then(function (result) {
                announce(result.body.message || (result.ok ? 'Saved.' : 'Something went wrong.'), result.ok);
                if (result.ok && result.body.row_id) {
                    swapElement(result.body.row_id, result.body.html);
                }
            })
            .catch(function () { announce('Network error. Please try again.', false); })
            .then(function () {
                // The form may have been replaced by swapElement; reset only if still attached.
                if (form.isConnected) { setBusy(form, false); }
            });
    });
})();
