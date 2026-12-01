<?php
/** @var array $types */

// Short description for each CSV report type shown on its card.
$reportHints = [
    'donors'    => 'Every donor with blood group, city, phone (masked) and donation count.',
    'hospitals' => 'Every hospital with licence number, verification status and trust score.',
    'requests'  => 'Every blood request with units, urgency, status and dates.',
    'donations' => 'Every recorded donation with donor, hospital and units.',
];
?>
<style>
    .rep-grid { display: grid; gap: 1.1rem; grid-template-columns: 1fr; margin: 1.25rem 0; }
    .rep-card { display: flex; flex-direction: column; gap: 0.6rem; align-items: flex-start; }
    .rep-icon {
        display: inline-grid; place-items: center;
        width: 52px; height: 52px; border-radius: 16px;
        background: var(--red-soft); color: var(--red);
    }
    .rep-card .btn { margin-top: auto; }
    @media (min-width: 640px) { .rep-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1000px) { .rep-grid { grid-template-columns: repeat(3, 1fr); } }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Reports</h1>
                <p class="muted">Export data as CSV. The file opens in Excel or Google Sheets.</p>
            </div>
        </div>

        <div class="rep-grid">
            <?php foreach ($types as $key => $label): ?>
                <article class="card rep-card">
                    <span class="rep-icon" aria-hidden="true"><?= icon('chart') ?></span>
                    <h2><?= e($label) ?></h2>
                    <p class="muted small"><?= e($reportHints[$key] ?? 'Full export with all current records.') ?></p>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('admin/reports?type=' . $key . '&download=1')) ?>">Download CSV</a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>