<?php
/** @var array $matches */
?>
<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Matched requests</h1>
                <p class="muted">Accept to share your contact details with the hospital. Hospitals never see your phone number before you accept.</p>
            </div>
        </div>

        <?php if (!$matches): ?>
            <div class="empty-state">No requests matched to you yet. Keep your availability ON.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table" id="matches-table">
                    <thead>
                        <tr>
                            <th scope="col">Hospital</th>
                            <th scope="col">Blood</th>
                            <th scope="col">Urgency</th>
                            <th scope="col">Units</th>
                            <th scope="col">Required by</th>
                            <th scope="col">Your status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matches as $m):
                            $canAct = $m['status'] === 'notified' && $m['request_status'] === 'open' && strtotime($m['required_by']) > time();
                        ?>
                            <tr data-match-row="<?= (int) $m['id'] ?>">
                                <td>
                                    <strong><?= e($m['hospital_name']) ?></strong><br>
                                    <span class="muted small"><?= e($m['city_name']) ?><?= $m['ward'] ? ' &middot; ' . e($m['ward']) : '' ?></span>
                                </td>
                                <td><span class="blood-chip"><?= e($m['blood_group']) ?></span></td>
                                <td><span class="<?= 'pill pill-' . e($m['urgency']) ?>"><?= e(label($m['urgency'])) ?></span></td>
                                <td><?= (int) $m['units_fulfilled'] ?> / <?= (int) $m['units_needed'] ?></td>
                                <td><?= e(fmtDateTime($m['required_by'])) ?></td>
                                <td><span class="<?= tagClass($m['status']) ?>" data-status><?= e(label($m['status'])) ?></span></td>
                                <td>
                                    <?php if ($canAct): ?>
                                        <div class="row-actions">
                                            <form method="post" action="<?= e(url('donor/respond')) ?>" class="respond-form" data-respond>
                                                <?= \DonorNexa\Core\Csrf::field() ?>
                                                <input type="hidden" name="match_id" value="<?= (int) $m['id'] ?>">
                                                <button class="btn btn-success btn-sm" type="submit" name="action" value="accept">Accept</button>
                                            </form>
                                            <details class="decline-box">
                                                <summary>Decline</summary>
                                                <form method="post" action="<?= e(url('donor/respond')) ?>" class="respond-form" data-respond>
                                                    <?= \DonorNexa\Core\Csrf::field() ?>
                                                    <input type="hidden" name="match_id" value="<?= (int) $m['id'] ?>">
                                                    <label class="sr-only" for="reason-<?= (int) $m['id'] ?>">Reason (optional)</label>
                                                    <input id="reason-<?= (int) $m['id'] ?>" name="reason" maxlength="255" placeholder="Reason (optional)">
                                                    <button class="btn btn-outline btn-sm" type="submit" name="action" value="decline">Confirm decline</button>
                                                </form>
                                            </details>
                                        </div>
                                    <?php else: ?>
                                        <span class="muted small">
                                            <?= $m['status'] === 'accepted' ? 'Thank you. The hospital has your contact.' : '—' ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p id="respond-status" class="small muted" aria-live="polite"></p>
        <?php endif; ?>
    </div>
</section>