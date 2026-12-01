<?php
/**
 * Hospital dashboard row for one request. Re-rendered after fulfil or cancel.
 *
 * @var array $r Row from RequestRepository::listForHospital() or dashboardRow()
 */
?>
<tr id="request-row-<?= (int) $r['id'] ?>">
    <td><?= (int) $r['id'] ?></td>
    <td><span class="blood-chip"><?= e($r['blood_group']) ?></span></td>
    <td><span class="pill pill-<?= e($r['urgency']) ?>"><?= e(label($r['urgency'])) ?></span></td>
    <td><?= (int) $r['units_fulfilled'] ?> / <?= (int) $r['units_needed'] ?></td>
    <td><?= (int) $r['accepted_count'] ?></td>
    <td><span class="<?= tagClass($r['status']) ?>"><?= e(label($r['status'])) ?></span></td>
    <td class="row-actions">
        <a class="btn btn-outline btn-sm" href="<?= e(url('hospital/ranked?id=' . (int) $r['id'])) ?>">Donors</a>
        <?php if ($r['status'] === 'open'): ?>
            <form method="post" action="<?= e(url('hospital/request/close')) ?>" class="inline-form" data-ajax>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="request_id" value="<?= (int) $r['id'] ?>">
                <button class="btn btn-success btn-sm" name="action" value="fulfilled" type="submit">Fulfilled</button>
            </form>
            <form method="post" action="<?= e(url('hospital/request/close')) ?>" class="inline-form" data-ajax
                  data-confirm="Cancel this request? Your trust score will be reduced.">
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="request_id" value="<?= (int) $r['id'] ?>">
                <button class="btn btn-danger btn-sm" name="action" value="cancelled" type="submit">Cancel</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
