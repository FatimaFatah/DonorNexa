<?php
/** @var array $request */
/** @var array $matches */
/** @var int $remaining */
?>
<section class="section">
    <div class="container">
        <p><a href="<?= e(url('hospital')) ?>">&larr; Back to dashboard</a></p>
        <?php require BASE_PATH . '/templates/hospital/partials/request_header.php'; ?>

        <div class="section-head">
            <h2>Matched donors</h2>
            <p class="muted">Ranked by match score. Phone numbers stay masked until the donor accepts.</p>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <caption class="sr-only">Donors ranked by match score</caption>
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Donor</th>
                        <th scope="col">Blood</th>
                        <th scope="col">City</th>
                        <th scope="col">Score</th>
                        <th scope="col">Last donation</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$matches): ?>
                        <tr><td colspan="9" class="muted">No matching donors were found yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($matches as $i => $m): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= e($m['name']) ?></strong><br>
                                <span class="muted small"><?= (int) $m['total_donations'] ?> donation(s)</span>
                            </td>
                            <td><span class="blood-chip"><?= e($m['blood_group']) ?></span></td>
                            <td><?= e($m['city_name']) ?></td>
                            <td><span class="blood-chip"><?= e(number_format((float) $m['score'], 1)) ?></span></td>
                            <td><?= e(fmtDate($m['last_donation_date'])) ?></td>
                            <td><span class="<?= $m['contact_visible'] ? '' : 'masked' ?>"><?= e($m['phone']) ?></span></td>
                            <td><span class="<?= tagClass($m['status']) ?>"><?= e(label($m['status'])) ?></span></td>
                            <td>
                                <?php if ($m['status'] === 'accepted'): ?>
                                    <form method="post" action="<?= e(url('hospital/donation')) ?>" class="inline-form">
                                        <?= \DonorNexa\Core\Csrf::field() ?>
                                        <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                                        <input type="hidden" name="match_id" value="<?= (int) $m['id'] ?>">
                                        <label class="sr-only" for="units-<?= (int) $m['id'] ?>">Units donated</label>
                                        <select id="units-<?= (int) $m['id'] ?>" name="units">
                                            <option value="1">1 unit</option>
                                            <option value="2">2 units</option>
                                        </select>
                                        <button class="btn btn-success btn-sm" type="submit">Record donation</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted small">&mdash;</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="muted small">Phone numbers are masked until the donor accepts. Each reveal is recorded in the audit log.</p>
    </div>
</section>