<?php
/** @var array $donations */
/** @var int $totalUnits */
?>
<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Donations received</h1>
                <p class="muted">Every donation recorded against your requests.</p>
            </div>
            <div class="kpi" style="min-width:180px">
                <span class="kpi-label">Total units recorded</span>
                <span class="kpi-value"><?= (int) $totalUnits ?></span>
            </div>
        </div>

        <?php if (!$donations): ?>
            <div class="empty-state">No donations recorded yet.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Date</th>
                            <th scope="col">Donor</th>
                            <th scope="col">Blood</th>
                            <th scope="col">Units</th>
                            <th scope="col">Request</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($donations as $d): ?>
                            <tr>
                                <td><?= e(fmtDate($d['donated_on'])) ?></td>
                                <td><?= e($d['donor_name']) ?></td>
                                <td><span class="blood-chip"><?= e($d['blood_group']) ?></span></td>
                                <td><?= (int) $d['units'] ?></td>
                                <td><a href="<?= e(url('hospital/ranked?id=' . (int) $d['request_id'])) ?>">#<?= (int) $d['request_id'] ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>