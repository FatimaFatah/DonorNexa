<?php
/** @var array $history */
/** @var int $total */
/** @var array $badges */

$medalTones = ['gold', 'silver', 'bronze'];
$medalNums  = ['1', '5', '10'];
?>
<style>
    .hist-top { display: grid; gap: 1rem; grid-template-columns: 1fr; margin: 1.25rem 0; }
    .hist-total {
        display: flex; align-items: center; gap: 1rem;
        background: #fff; border: 1px solid var(--line); border-radius: var(--radius);
        box-shadow: var(--shadow-sm); padding: 1.2rem 1.3rem;
    }
    .hist-total .kpi-value { font-size: 2rem; }
    .hist-medals { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; text-align: center; align-self: center; }
    .hist-medal {
        display: inline-grid; place-items: center; margin: 0 auto 0.3rem;
        width: 50px; height: 50px; border-radius: 50%; color: #fff; font-weight: 800;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }
    .hist-medal.is-gold   { background: linear-gradient(145deg, #ffd76a, #e0a100); }
    .hist-medal.is-silver { background: linear-gradient(145deg, #dfe5ec, #8b97a6); }
    .hist-medal.is-bronze { background: linear-gradient(145deg, #e7a96f, #a8612b); }
    .hist-medal.is-locked { background: #e5e9f0; color: #94a3b8; box-shadow: none; }
    .hist-medal-label { font-size: 0.78rem; color: var(--muted); }
    @media (min-width: 720px) { .hist-top { grid-template-columns: 1fr 2fr; } }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Donation history</h1>
                <p class="muted">Every donation you have made, with the hospital and blood group.</p>
            </div>
        </div>

        <div class="hist-top">
            <article class="hist-total">
                <span class="dn-kpi-icon" aria-hidden="true" style="display:inline-grid;place-items:center;width:52px;height:52px;border-radius:16px;background:var(--red-soft);color:var(--red);"><?= icon('drop') ?></span>
                <div>
                    <div class="kpi-label">Total donations</div>
                    <div class="kpi-value"><?= (int) $total ?></div>
                </div>
            </article>

            <article class="card hist-medals-card">
                <div class="hist-medals">
                    <?php foreach ($badges as $i => $badge): ?>
                        <div>
                            <span class="hist-medal <?= $badge['earned'] ? 'is-' . $medalTones[$i] : 'is-locked' ?>"
                                  aria-hidden="true"><?= e($medalNums[$i] ?? '') ?></span>
                            <div class="hist-medal-label">
                                <?= e($badge['label']) ?>
                                <?= $badge['earned'] ? '' : '<span class="sr-only">(locked)</span>' ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </div>

        <?php if (!$history): ?>
            <div class="empty-state">No donations recorded yet. Thank you for being ready to help.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Hospital</th>
                            <th scope="col">City</th>
                            <th scope="col">Blood</th>
                            <th scope="col">Units</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?= e(fmtDate($h['donated_on'])) ?></td>
                                <td><?= e($h['hospital_name']) ?></td>
                                <td><?= e($h['city_name']) ?></td>
                                <td><span class="blood-chip"><?= e($h['blood_group']) ?></span></td>
                                <td><?= (int) $h['units'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>