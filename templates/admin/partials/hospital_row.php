<?php
/**
 * Hospital table row (admin verification list). Re-rendered after approve/reject.
 *
 * @var array $h Row from HospitalRepository::list() or findRow()
 */
?>
<tr id="hospital-row-<?= (int) $h['user_id'] ?>">
    <td><?= e($h['hospital_name']) ?><br><span class="muted small"><?= e($h['email']) ?></span></td>
    <td><?= e($h['licence_no']) ?></td>
    <td><?= e($h['city_name']) ?></td>
    <td><a href="<?= e(url('admin/licence?id=' . (int) $h['user_id'])) ?>" target="_blank" rel="noopener">View PDF</a></td>
    <td><?= (int) $h['trust_score'] ?></td>
    <td><span class="<?= tagClass($h['verification_status']) ?>"><?= e(label($h['verification_status'])) ?></span></td>
    <td class="row-actions">
        <?php if ($h['verification_status'] !== 'verified'): ?>
            <form method="post" action="<?= e(url('admin/hospitals/verify')) ?>" class="inline-form" data-ajax>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= (int) $h['user_id'] ?>">
                <button class="btn btn-success btn-sm" name="decision" value="approve" type="submit">Approve</button>
            </form>
        <?php endif; ?>
        <?php if ($h['verification_status'] !== 'rejected'): ?>
            <form method="post" action="<?= e(url('admin/hospitals/verify')) ?>" class="inline-form" data-ajax
                  data-confirm="Reject this hospital and block its account?">
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= (int) $h['user_id'] ?>">
                <button class="btn btn-danger btn-sm" name="decision" value="reject" type="submit">Reject</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
