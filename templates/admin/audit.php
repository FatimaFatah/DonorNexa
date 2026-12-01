<?php
/** @var array $rows */
/** @var \DonorNexa\Core\Pagination $pager */
/** @var array $filters */
?>
<style>
    .adm-card { padding: 1.1rem; }
    .adm-card .filter-bar { margin-top: 0; }
    .audit-action { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 0.85rem; color: var(--navy); }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Audit log</h1>
                <p class="muted">Every status change with user, old value, new value, IP address and time.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="get" class="filter-bar" role="search">
                <label class="sr-only" for="q">Search audit log</label>
                <input id="q" name="q" type="search" placeholder="Action, entity or user" value="<?= oldVal($filters, 'q') ?>">
                <button class="btn btn-outline btn-sm" type="submit">Search</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">Time</th>
                            <th scope="col">User</th>
                            <th scope="col">Action</th>
                            <th scope="col">Entity</th>
                            <th scope="col">Old</th>
                            <th scope="col">New</th>
                            <th scope="col">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$rows): ?>
                            <tr><td colspan="7" class="muted">No audit entries found.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($rows as $a): ?>
                            <tr>
                                <td><?= e(fmtDateTime($a['created_at'])) ?></td>
                                <td><?= e($a['user_name'] ?? 'System') ?></td>
                                <td><span class="audit-action"><?= e($a['action']) ?></span></td>
                                <td><?= e($a['entity']) ?><?= $a['entity_id'] ? ' #' . (int) $a['entity_id'] : '' ?></td>
                                <td><?= e($a['old_value'] ?? '—') ?></td>
                                <td><?= e($a['new_value'] ?? '—') ?></td>
                                <td><?= e($a['ip_address']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
        </div>
    </div>
</section>