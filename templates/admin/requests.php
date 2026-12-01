<?php
/** @var array $rows */
/** @var \DonorNexa\Core\Pagination $pager */
/** @var array $filters */
/** @var string $sort */
/** @var string $dir */
/** @var string[] $groups */
?>
<style>
    .adm-card { padding: 1.1rem; }
    .adm-card .filter-bar { margin-top: 0; }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Blood requests</h1>
                <p class="muted">All requests across hospitals. Search, filter and sort.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="get" class="filter-bar" role="search">
                <label class="sr-only" for="q">Search</label>
                <input id="q" name="q" type="search" placeholder="Hospital or ward" value="<?= oldVal($filters, 'q') ?>">

                <label class="sr-only" for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (['open', 'fulfilled', 'cancelled', 'expired'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(label($s)) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="sr-only" for="urgency">Urgency</label>
                <select id="urgency" name="urgency">
                    <option value="">All urgency</option>
                    <?php foreach (['critical', 'urgent', 'normal'] as $u): ?>
                        <option value="<?= e($u) ?>" <?= ($filters['urgency'] ?? '') === $u ? 'selected' : '' ?>><?= e(label($u)) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="sr-only" for="blood_group">Blood group</label>
                <select id="blood_group" name="blood_group">
                    <option value="">All groups</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= e($g) ?>" <?= ($filters['blood_group'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                    <?php endforeach; ?>
                </select>

                <button class="btn btn-outline btn-sm" type="submit">Filter</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Hospital</th>
                            <th scope="col">Blood</th>
                            <th scope="col"><a href="<?= e(sortUrl('urgency', $sort, $dir)) ?>">Urgency<?= sortMark('urgency', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('units', $sort, $dir)) ?>">Units<?= sortMark('units', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('required_by', $sort, $dir)) ?>">Required by<?= sortMark('required_by', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('created', $sort, $dir)) ?>">Created<?= sortMark('created', $sort, $dir) ?></a></th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$rows): ?>
                            <tr><td colspan="8" class="muted">No requests match these filters.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td><?= (int) $r['id'] ?></td>
                                <td><?= e($r['hospital_name']) ?><br><span class="muted small"><?= e($r['city_name']) ?></span></td>
                                <td><span class="blood-chip"><?= e($r['blood_group']) ?></span></td>
                                <td><span class="pill pill-<?= e($r['urgency']) ?>"><?= e(label($r['urgency'])) ?></span></td>
                                <td><?= (int) $r['units_fulfilled'] ?> / <?= (int) $r['units_needed'] ?></td>
                                <td><?= e(fmtDateTime($r['required_by'])) ?></td>
                                <td><?= e(fmtDateTime($r['created_at'])) ?></td>
                                <td><span class="<?= tagClass($r['status']) ?>"><?= e(label($r['status'])) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
        </div>
    </div>
</section>