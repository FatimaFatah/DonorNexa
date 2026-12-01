<?php
/** @var array $overview */
/** @var array $pending */
/** @var array $recentAudit */

/**
 * Picks an icon and colour for an audit action so the activity list is easy to scan.
 * Returns [icon name, CSS tone class].
 */
$activityTone = function (string $action): array {
    if (str_contains($action, 'block')) {
        return ['user', 'is-red'];
    }
    if (str_contains($action, 'verif') || str_contains($action, 'accept') || str_contains($action, 'fulfil')) {
        return ['check', 'is-green'];
    }
    if (str_contains($action, 'cancel') || str_contains($action, 'reject') || str_contains($action, 'expire')) {
        return ['megaphone', 'is-red'];
    }
    return ['clock', 'is-blue'];
};
?>
<style>
    .ad-kpis { display: grid; gap: 1rem; grid-template-columns: 1fr 1fr; margin: 1.25rem 0; }
    .ad-kpi {
        display: flex; align-items: center; gap: 0.9rem;
        background: #fff; border: 1px solid var(--line); border-radius: var(--radius);
        box-shadow: var(--shadow-sm); padding: 1.1rem 1.1rem;
    }
    .ad-kpi-icon {
        display: inline-grid; place-items: center; flex-shrink: 0;
        width: 48px; height: 48px; border-radius: 15px;
        background: var(--navy-soft); color: var(--navy);
    }
    .ad-kpi-icon.is-red   { background: var(--red-soft); color: var(--red); }
    .ad-kpi-icon.is-green { background: var(--success-soft); color: var(--success); }
    .ad-kpi-icon.is-blue  { background: var(--blue-soft); color: var(--blue); }
    .ad-kpi-value { font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1.15; }
    .ad-kpi-value a { color: inherit; }
    .ad-kpi-label { color: var(--muted); font-size: 0.82rem; }

    .ad-card-head { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 0.6rem; flex-wrap: wrap; }
    .ad-card-head h2 { margin: 0; font-size: 1.1rem; }
    .ad-legend { display: flex; gap: 1rem; flex-wrap: wrap; margin: 0.25rem 0 0.5rem; }
    .ad-legend span { display: inline-flex; align-items: center; gap: 0.4rem; color: var(--muted); font-size: 0.85rem; }

    .ad-activity { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.7rem; }
    .ad-activity li { display: flex; align-items: center; gap: 0.75rem; }
    .ad-activity-icon {
        display: inline-grid; place-items: center; flex-shrink: 0;
        width: 36px; height: 36px; border-radius: 50%;
        background: var(--blue-soft); color: var(--blue);
    }
    .ad-activity-icon.is-green { background: var(--success-soft); color: var(--success); }
    .ad-activity-icon.is-red   { background: var(--red-soft); color: var(--red); }
    .ad-activity-icon .icon { width: 18px; height: 18px; }
    .ad-activity-text { font-weight: 600; color: var(--navy); font-size: 0.92rem; }

    .ad-grid-main { display: grid; gap: 1.1rem; grid-template-columns: 1fr; margin: 1.1rem 0; }
    .ad-grid-main > .card { margin: 0; }

    @media (min-width: 720px) {
        .ad-kpis { grid-template-columns: repeat(3, 1fr); }
    }
    @media (min-width: 960px) {
        .ad-kpis { grid-template-columns: repeat(5, 1fr); }
        .ad-grid-two { grid-template-columns: 1.4fr 1fr; }
        .ad-grid-three { grid-template-columns: 1.6fr 1fr; }
    }
    @media (min-width: 960px) {
        .ad-grid-main { grid-template-columns: 1fr 1fr; }
    }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="muted">System overview and management tools. Charts refresh from the database.</p>
            </div>
        </div>

        <div class="ad-kpis">
            <article class="ad-kpi">
                <span class="ad-kpi-icon is-blue" aria-hidden="true"><?= icon('users') ?></span>
                <div>
                    <div class="ad-kpi-value"><?= number_format($overview['eligible_donors']) ?></div>
                    <div class="ad-kpi-label">Eligible donors now</div>
                </div>
            </article>

            <article class="ad-kpi">
                <span class="ad-kpi-icon" aria-hidden="true"><?= icon('hospital') ?></span>
                <div>
                    <div class="ad-kpi-value"><a href="<?= e(url('admin/hospitals?status=pending')) ?>"><?= (int) $overview['pending_hospitals'] ?></a></div>
                    <div class="ad-kpi-label">Hospitals pending</div>
                </div>
            </article>

            <article class="ad-kpi">
                <span class="ad-kpi-icon is-red" aria-hidden="true"><?= icon('megaphone') ?></span>
                <div>
                    <div class="ad-kpi-value"><?= (int) $overview['open_critical'] ?></div>
                    <div class="ad-kpi-label">Open critical requests</div>
                </div>
            </article>

            <article class="ad-kpi">
                <span class="ad-kpi-icon is-red" aria-hidden="true"><?= icon('shield') ?></span>
                <div>
                    <div class="ad-kpi-value"><?= (int) $overview['blocked_users'] ?></div>
                    <div class="ad-kpi-label">Blocked users</div>
                </div>
            </article>

            <article class="ad-kpi">
                <span class="ad-kpi-icon is-green" aria-hidden="true"><?= icon('check') ?></span>
                <div>
                    <div class="ad-kpi-value"><?= e($overview['fulfilment_rate']) ?>%</div>
                    <div class="ad-kpi-label">Fulfilment rate</div>
                </div>
            </article>
        </div>

        <div class="ad-grid-main ad-grid-two">
            <article class="card">
                <div class="ad-card-head">
                    <h2>Requests per week</h2>
                </div>
                <div class="chart-box" data-chart="weekly" role="img" aria-label="Bar chart of requests per week">
                    <p class="muted small">Loading chart…</p>
                </div>
            </article>

            <article class="card">
                <div class="ad-card-head">
                    <h2>Blood group: demand vs supply</h2>
                </div>
                <div class="ad-legend">
                    <span><span class="swatch swatch-demand"></span> Demand (units requested)</span>
                    <span><span class="swatch swatch-supply"></span> Supply (in stock)</span>
                </div>
                <div class="chart-box" data-chart="supply" role="img" aria-label="Bar chart of demand versus supply by blood group">
                    <p class="muted small">Loading chart…</p>
                </div>
            </article>
        </div>

        <div class="ad-grid-main ad-grid-three">
            <article class="card">
                <div class="ad-card-head">
                    <h2>Fulfilment rate over time</h2>
                </div>
                <p class="muted small">Share of units fulfilled, grouped by the week each request was created.</p>
                <div class="chart-box" data-chart="fulfilment" role="img" aria-label="Line chart of weekly fulfilment rate in percent">
                    <p class="muted small">Loading chart…</p>
                </div>
            </article>

            <article class="card">
                <div class="ad-card-head">
                    <h2>Recent activity</h2>
                    <a class="small" href="<?= e(url('admin/audit')) ?>">Full audit log &rarr;</a>
                </div>
                <?php if (!$recentAudit): ?>
                    <p class="muted">No activity recorded yet.</p>
                <?php else: ?>
                    <ul class="ad-activity">
                        <?php foreach ($recentAudit as $a):
                            [$iconName, $tone] = $activityTone((string) $a['action']);
                        ?>
                            <li>
                                <span class="ad-activity-icon <?= e($tone) ?>" aria-hidden="true"><?= icon($iconName) ?></span>
                                <div>
                                    <div class="ad-activity-text"><?= e(label($a['action'])) ?></div>
                                    <span class="muted small"><?= e(fmtDateTime($a['created_at'])) ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        </div>

        <div class="ad-grid-main">
            <article class="card">
                <div class="ad-card-head">
                    <h2>Hospitals awaiting verification</h2>
                    <a class="small" href="<?= e(url('admin/hospitals?status=pending')) ?>">Review all &rarr;</a>
                </div>
                <?php if (!$pending): ?>
                    <p class="muted">No pending hospitals.</p>
                <?php else: ?>
                    <ul class="notif-list">
                        <?php foreach ($pending as $h): ?>
                            <li>
                                <strong><?= e($h['hospital_name']) ?></strong> &middot; <?= e($h['city_name']) ?>
                                <a class="small" href="<?= e(url('admin/hospitals?status=pending')) ?>">Review</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>