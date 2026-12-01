/* DonorNexa - admin dashboard charts, drawn as inline SVG from api/chart_data.php. */
(function () {
    'use strict';

    var apiMeta = document.querySelector('meta[name="api-base"]');
    var boxes = document.querySelectorAll('[data-chart]');
    if (!boxes.length || !apiMeta || !window.fetch) { return; }

    var NS = 'http://www.w3.org/2000/svg';

    function el(name, attrs, text) {
        var node = document.createElementNS(NS, name);
        Object.keys(attrs || {}).forEach(function (k) { node.setAttribute(k, attrs[k]); });
        if (text != null) { node.textContent = text; }
        return node;
    }

    function empty(box, message) {
        box.innerHTML = '<p class="chart-empty small">' + message + '</p>';
    }

    /** Grouped vertical bars. series: [{label, values, cls}] */
    function bars(box, labels, series) {
        var W = 520, H = 220, PAD = 36, BOTTOM = 30;
        var max = 1;
        series.forEach(function (s) { s.values.forEach(function (v) { if (v > max) { max = v; } }); });

        var svg = el('svg', { viewBox: '0 0 ' + W + ' ' + H, role: 'presentation' });
        var plotH = H - BOTTOM - 10;
        var groupW = (W - PAD) / Math.max(labels.length, 1);
        var barW = Math.max(4, (groupW * 0.7) / Math.max(series.length, 1));

        // Gridlines and Y labels
        [0, 0.5, 1].forEach(function (f) {
            var y = 10 + plotH * (1 - f);
            svg.appendChild(el('line', { x1: PAD, x2: W, y1: y, y2: y, stroke: '#e2e8f0' }));
            svg.appendChild(el('text', { x: PAD - 6, y: y + 4, 'text-anchor': 'end', 'font-size': 11, fill: '#64748b' }, Math.round(max * f)));
        });

        labels.forEach(function (label, i) {
            var gx = PAD + i * groupW + groupW * 0.15;
            series.forEach(function (s, j) {
                var v = s.values[i] || 0;
                var h = (v / max) * plotH;
                var x = gx + j * barW;
                var rect = el('rect', { x: x, y: 10 + plotH - h, width: barW - 2, height: Math.max(h, 0), rx: 3, class: s.cls });
                var title = el('title', {}, label + ' · ' + s.label + ': ' + v);
                rect.appendChild(title);
                svg.appendChild(rect);
            });
            svg.appendChild(el('text', { x: gx + barW, y: H - 8, 'text-anchor': 'middle', 'font-size': 11, fill: '#475569' }, label));
        });

        box.innerHTML = '';
        box.appendChild(svg);
    }

    /** Line chart with a 0-100% scale. values are percentages. */
    function line(box, labels, values) {
        var W = 520, H = 220, PAD = 36, BOTTOM = 30, TOP = 10;
        var plotH = H - BOTTOM - TOP;
        var svg = el('svg', { viewBox: '0 0 ' + W + ' ' + H, role: 'presentation' });

        [0, 50, 100].forEach(function (p) {
            var y = TOP + plotH * (1 - p / 100);
            svg.appendChild(el('line', { x1: PAD, x2: W, y1: y, y2: y, stroke: '#e2e8f0' }));
            svg.appendChild(el('text', { x: PAD - 6, y: y + 4, 'text-anchor': 'end', 'font-size': 11, fill: '#64748b' }, p + '%'));
        });

        var step = labels.length > 1 ? (W - PAD - 20) / (labels.length - 1) : 0;
        var points = values.map(function (v, i) {
            return [PAD + 10 + i * step, TOP + plotH * (1 - Math.min(Math.max(v, 0), 100) / 100)];
        });

        svg.appendChild(el('polyline', {
            class: 'line-series',
            points: points.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' ')
        }));

        points.forEach(function (p, i) {
            var dot = el('circle', { class: 'line-dot', cx: p[0], cy: p[1], r: 4 });
            dot.appendChild(el('title', {}, labels[i] + ': ' + values[i] + '%'));
            svg.appendChild(dot);
            svg.appendChild(el('text', { x: p[0], y: H - 8, 'text-anchor': 'middle', 'font-size': 11, fill: '#475569' }, labels[i]));
        });

        box.innerHTML = '';
        box.appendChild(svg);
    }

    fetch(apiMeta.getAttribute('content') + '/chart_data.php', { credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (!data.ok) { throw new Error(data.error); }

            boxes.forEach(function (box) {
                var kind = box.getAttribute('data-chart');

                if (kind === 'weekly') {
                    if (!data.weekly.labels.length) { return empty(box, 'No requests in the last 8 weeks.'); }
                    bars(box, data.weekly.labels, [{ label: 'Requests', values: data.weekly.values, cls: 'bar-demand' }]);
                }

                if (kind === 'fulfilment') {
                    var f = data.fulfilmentWeekly;
                    if (!f.labels.length) { return empty(box, 'No requests in the last 8 weeks.'); }
                    line(box, f.labels, f.values);
                }

                if (kind === 'supply') {
                    var s = data.bloodSupply;
                    if (!s.labels.length) { return empty(box, 'No blood group data yet.'); }
                    bars(box, s.labels, [
                        { label: 'Demand', values: s.demand, cls: 'bar-demand' },
                        { label: 'Supply', values: s.supply, cls: 'bar-supply' }
                    ]);
                }
            });
        })
        .catch(function () {
            boxes.forEach(function (box) { empty(box, 'Chart data is temporarily unavailable.'); });
        });
})();
