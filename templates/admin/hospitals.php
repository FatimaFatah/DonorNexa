<?php
/** @var array $rows */
/** @var \DonorNexa\Core\Pagination $pager */
/** @var array $filters */
/** @var string $sort */
/** @var string $dir */
?>
<style>
    .adm-card { padding: 1.1rem; }
    .adm-card .filter-bar { margin-top: 0; }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Hospital verification</h1>
                <p class="muted">Check the licence document, then approve or reject. Rejected hospitals are blocked.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="get" class="filter-bar" role="search">
                <label class="sr-only" for="q">Search hospitals</label>
                <input id="q" name="q" type="search" placeholder="Name, licence or city" value="<?= oldVal($filters, 'q') ?>">
                <label class="sr-only" for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (['pending', 'verified', 'rejected'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(label($s)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline btn-sm" type="submit">Filter</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col"><a href="<?= e(sortUrl('name', $sort, $dir)) ?>">Hospital<?= sortMark('name', $sort, $dir) ?></a></th>
                            <th scope="col">Licence no</th>
                            <th scope="col">City</th>
                            <th scope="col">Licence</th>
                            <th scope="col"><a href="<?= e(sortUrl('trust', $sort, $dir)) ?>">Trust<?= sortMark('trust', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('status', $sort, $dir)) ?>">Status<?= sortMark('status', $sort, $dir) ?></a></th>
                            <th scope="col">Decision</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$rows): ?>
                            <tr><td colspan="7" class="muted">No hospitals match these filters.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($rows as $h): ?>
                            <?php require BASE_PATH . '/templates/admin/partials/hospital_row.php'; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
        </div>
    </div>
</section>