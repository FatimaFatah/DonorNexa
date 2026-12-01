<?php
/** @var array $hospital */
/** @var bool $canPost */
/** @var array $requests */
/** @var \DonorNexa\Core\Pagination $pager */
/** @var array $notifications */
/** @var array $stock */

$totalUnits = array_sum(array_map(fn ($row) => (int) $row['units_available'], $stock));
$statusLabel = label($hospital['verification_status']);
?>
<style>
    .hd-kpis { display: grid; gap: 1rem; grid-template-columns: 1fr; margin: 1.25rem 0; }
    .hd-kpi {
        display: flex; align-items: center; gap: 1rem;
        background: #fff; border: 1px solid var(--line); border-radius: var(--radius);
        box-shadow: var(--shadow-sm); padding: 1.1rem 1.25rem;
    }
    .hd-kpi-icon {
        display: inline-grid; place-items: center; flex-shrink: 0;
        width: 50px; height: 50px; border-radius: 16px;
        background: var(--red-soft); color: var(--red);
    }
    .hd-kpi-icon.is-blue  { background: var(--blue-soft); color: var(--blue); }
    .hd-kpi-icon.is-green { background: var(--success-soft); color: var(--success); }
    .hd-kpi-icon.is-navy  { background: var(--navy-soft); color: var(--navy); }
    .hd-kpi-label { color: var(--muted); font-size: 0.85rem; }
    .hd-kpi-value { font-size: 1.4rem; font-weight: 800; color: var(--navy); line-height: 1.2; }
    .hd-card-head { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 0.75rem; }
    .hd-card-head h2 { margin: 0; }
    @media (min-width: 720px) { .hd-kpis { grid-template-columns: repeat(4, 1fr); } }
    @media (min-width: 1000px) { .hd-main-grid { grid-template-columns: 1.6fr 1fr; } }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1><?= e($hospital['hospital_name']) ?></h1>
                <p class="muted">
                    <?= e($hospital['city_name']) ?> &middot; Licence <?= e($hospital['licence_no']) ?>
                    &middot; Trust score <strong><?= (int) $hospital['trust_score'] ?></strong>/100
                </p>
            </div>
            <?php if ($canPost): ?>
                <a class="btn btn-primary btn-lg" href="<?= e(url('hospital/request/new')) ?>"><?= icon('plus', 'icon-sm') ?> New blood request</a>
            <?php endif; ?>
        </div>

        <?php if ($hospital['verification_status'] === 'pending'): ?>
            <div class="notice notice-warn">Your hospital is pending verification by an administrator. You can post requests once verified.</div>
        <?php elseif ($hospital['verification_status'] === 'rejected'): ?>
            <div class="notice notice-warn">Your hospital registration was rejected. Please contact the administrator.</div>
        <?php elseif (!$canPost): ?>
            <div class="notice notice-warn">Your trust score is too low to post new requests. Please contact the administrator.</div>
        <?php endif; ?>

        <div class="hd-kpis">
            <article class="hd-kpi">
                <span class="hd-kpi-icon" aria-hidden="true"><?= icon('clipboard') ?></span>
                <div>
                    <div class="hd-kpi-label">Total requests</div>
                    <div class="hd-kpi-value"><?= (int) $pager->total ?></div>
                </div>
            </article>
            <article class="hd-kpi">
                <span class="hd-kpi-icon is-blue" aria-hidden="true"><?= icon('box') ?></span>
                <div>
                    <div class="hd-kpi-label">Units in stock</div>
                    <div class="hd-kpi-value"><?= (int) $totalUnits ?> Units</div>
                </div>
            </article>
            <article class="hd-kpi">
                <span class="hd-kpi-icon is-green" aria-hidden="true"><?= icon('shield') ?></span>
                <div>
                    <div class="hd-kpi-label">Trust score</div>
                    <div class="hd-kpi-value"><?= (int) $hospital['trust_score'] ?>/100</div>
                </div>
            </article>
            <article class="hd-kpi">
                <span class="hd-kpi-icon is-navy" aria-hidden="true"><?= icon('hospital') ?></span>
                <div>
                    <div class="hd-kpi-label">Verification</div>
                    <div class="hd-kpi-value"><?= e($statusLabel) ?></div>
                </div>
            </article>
        </div>

        <div class="dash-grid hd-main-grid">
            <article class="card dash-main">
                <div class="hd-card-head">
                    <h2>Recent requests</h2>
                    <a class="small" href="<?= e(url('hospital/request/new')) ?>">New request &rarr;</a>
                </div>
                <?php if (!$requests): ?>
                    <p class="muted">No requests yet.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Blood</th>
                                    <th scope="col">Urgency</th>
                                    <th scope="col">Fulfilled</th>
                                    <th scope="col">Accepted</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($requests as $r): ?>
                                    <?php require BASE_PATH . '/templates/hospital/partials/request_row.php'; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
                <?php endif; ?>
            </article>

            <article class="card">
                <div class="hd-card-head">
                    <h2>Blood inventory</h2>
                    <a class="small" href="<?= e(url('hospital/inventory')) ?>">Manage &rarr;</a>
                </div>
                <?php require BASE_PATH . '/templates/hospital/partials/blood_donut.php'; ?>
            </article>

            <article class="card">
                <h2>Notifications</h2>
                <?php if (!$notifications): ?>
                    <p class="muted">No notifications.</p>
                <?php else: ?>
                    <ul class="notif-list">
                        <?php foreach ($notifications as $n): ?>
                            <li class="<?= $n['is_read'] ? '' : 'is-unread' ?>">
                                <?= e($n['message']) ?>
                                <span class="muted small"><?= e(fmtDateTime($n['created_at'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        </div>
    </div>
</section>