<?php
/**
 * User table row (admin moderation). Re-rendered after block/unblock.
 *
 * @var array $u Row from UserRepository::list() or listRow()
 */
use DonorNexa\Core\Auth;
?>
<tr id="user-row-<?= (int) $u['id'] ?>">
    <td><?= e($u['name']) ?></td>
    <td><?= e($u['email']) ?></td>
    <td><?= e(label($u['role'])) ?></td>
    <td><?= $u['blood_group'] ? '<span class="blood-chip">' . e($u['blood_group']) . '</span>' : e($u['hospital_name'] ?? '—') ?></td>
    <td><span class="<?= tagClass($u['status']) ?>"><?= e(label($u['status'])) ?></span></td>
    <td><?= e(fmtDate($u['created_at'])) ?></td>
    <td>
        <?php if ($u['role'] !== 'admin' && (int) $u['id'] !== Auth::id()): ?>
            <form method="post" action="<?= e(url('admin/users/status')) ?>" class="inline-form" data-ajax>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                <?php if ($u['status'] === 'blocked'): ?>
                    <button class="btn btn-success btn-sm" name="status" value="active" type="submit">Unblock</button>
                <?php else: ?>
                    <button class="btn btn-danger btn-sm" name="status" value="blocked" type="submit">Block</button>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <span class="muted small">—</span>
        <?php endif; ?>
    </td>
</tr>
