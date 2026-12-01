<?php
/** @var array $history  @var int $total  @var array $badges */
?>
<section class="section">
    <div class="container">
        <div class="section-head">
            <h1>Donation history</h1>
            <p class="muted">You have donated <strong><?= (int) $total ?></strong> time(s).</p>
        </div>

        <ul class="badge-list">
            <?php foreach ($badges as $badge): ?>
                <li class="badge <?= $badge['earned'] ? 'badge-earned' : 'badge-locked' ?>">
                    <?= icon('check', 'icon-sm') ?> <?= e($badge['label']) ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if (!$history): ?>
            <div class="empty-state">No donations recorded yet. Thank you for being ready to help.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th scope="col">Date</th><th scope="col">Hospital</th><th scope="col">City</th><th scope="col">Blood</th><th scope="col">Units</th></tr>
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
