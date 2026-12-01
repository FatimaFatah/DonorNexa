/* DonorNexa - shared front-end behaviour */
(function () {
    'use strict';

    /* ---------- Mobile navigation toggle ---------- */
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Live homepage statistics (AJAX, no page reload) ---------- */
    var statsBox = document.querySelector('[data-stat]');
    var statusEl = document.getElementById('stats-status');
    var apiBase = document.querySelector('meta[name="api-base"]');

    if (!statsBox || !apiBase || !window.fetch) {
        return;
    }

    var endpoint = apiBase.getAttribute('content') + '/stats.php';
    var REFRESH_MS = 30000;

    function formatNumber(value) {
        return Number(value).toLocaleString('en-US');
    }

    function renderStats(data) {
        document.querySelectorAll('[data-stat]').forEach(function (el) {
            var key = el.getAttribute('data-stat');
            if (Object.prototype.hasOwnProperty.call(data, key)) {
                el.textContent = formatNumber(data[key]);
            }
        });
    }

    function loadStats() {
        fetch(endpoint, { headers: { 'Accept': 'application/json' } })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function (payload) {
                if (!payload.ok) {
                    throw new Error(payload.error || 'Unknown error');
                }
                renderStats(payload.data);
                if (statusEl) {
                    statusEl.textContent = 'Updated ' + new Date().toLocaleTimeString();
                }
            })
            .catch(function () {
                if (statusEl) {
                    statusEl.textContent = 'Live statistics are temporarily unavailable.';
                }
            });
    }

    setInterval(loadStats, REFRESH_MS);
})();
