<?php
/**
 * Donor record row (admin donor list). Phone is masked, as in the search API.
 *
 * @var array $d Row from DonorRepository::adminList() or adminRow()
 */
?>
<tr id="donor-row-<?= (int) $d['user_id'] ?>">
    <td><?= e($d['name']) ?><br><span class="muted small"><?= e($d['email']) ?></span></td>
    <td><span class="blood-chip"><?= e($d['blood_group']) ?></span></td>
    <td><?= e($d['city_name']) ?></td>
    <td class="masked"><?= e(maskPhone($d['phone'])) ?></td>
    <td><?= $d['is_available'] ? 'On' : 'Off' ?></td>
    <td>
        <span class="tag <?= $d['is_eligible'] ? 'tag-accepted' : 'tag-muted' ?>">
            <?= $d['is_eligible'] ? 'Eligible' : 'Not eligible' ?>
        </span>
    </td>
    <td><?= e(fmtDate($d['last_donation_date'])) ?></td>
    <td><?= (int) $d['total_donations'] ?></td>
    <td><span class="<?= tagClass($d['status']) ?>"><?= e(label($d['status'])) ?></span></td>
    <td class="row-actions">
        <form method="post" action="<?= e(url('admin/users/status')) ?>" class="inline-form" data-ajax>
            <?= \DonorNexa\Core\Csrf::field() ?>
            <input type="hidden" name="user_id" value="<?= (int) $d['user_id'] ?>">
            <input type="hidden" name="context" value="donors">
            <?php if ($d['status'] === 'blocked'): ?>
                <button class="btn btn-success btn-sm" name="status" value="active" type="submit">Unblock</button>
            <?php else: ?>
                <button class="btn btn-danger btn-sm" name="status" value="blocked" type="submit">Block</button>
            <?php endif; ?>
        </form>
    </td>
</tr>
