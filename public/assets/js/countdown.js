/* DonorNexa - countdown timers for public emergencies */
(function () {
    'use strict';

    var timers = document.querySelectorAll('.countdown[data-seconds]');
    if (!timers.length) {
        return;
    }

    // Each timer stores the seconds remaining when the page was rendered.
    var startedAt = Date.now();
    var initial = [];
    timers.forEach(function (el) {
        initial.push(parseInt(el.getAttribute('data-seconds'), 10) || 0);
    });

    function pad(n) {
        return (n < 10 ? '0' : '') + n;
    }

    function format(totalSeconds) {
        var h = Math.floor(totalSeconds / 3600);
        var m = Math.floor((totalSeconds % 3600) / 60);
        var s = totalSeconds % 60;
        return pad(h) + ':' + pad(m) + ':' + pad(s);
    }

    function tick() {
        var elapsed = Math.floor((Date.now() - startedAt) / 1000);

        timers.forEach(function (el, i) {
            var remaining = initial[i] - elapsed;
            var label = el.querySelector('.countdown-text') || el;

            if (remaining <= 0) {
                label.textContent = 'Expired';
                el.classList.add('is-expired');
            } else {
                label.textContent = format(remaining);
            }
        });
    }

    tick();
    setInterval(tick, 1000);
})();
