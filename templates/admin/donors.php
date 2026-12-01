<?php
/** @var array $rows */
/** @var \DonorNexa\Core\Pagination $pager */
/** @var array $filters */
/** @var string $sort */
/** @var string $dir */
/** @var string[] $groups */
/** @var array $cities */
?>
<style>
    .adm-card { padding: 1.1rem; }
    .adm-card .filter-bar { margin-top: 0; }
    .adm-filter-actions { display: flex; gap: 0.5rem; align-items: center; }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Donor records</h1>
                <p class="muted">Search, filter and sort donors. Phone numbers are masked. Block or unblock updates the row in place.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="get" class="filter-bar" role="search">
                <label class="sr-only" for="q">Search donors</label>
                <input id="q" name="q" type="search" placeholder="Name, email or phone" value="<?= oldVal($filters, 'q') ?>">

                <label class="sr-only" for="blood_group">Blood group</label>
                <select id="blood_group" name="blood_group">
                    <option value="">All groups</option>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= e($g) ?>" <?= ($filters['blood_group'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="sr-only" for="city_id">City</label>
                <select id="city_id" name="city_id">
                    <option value="">All cities</option>
                    <?php foreach ($cities as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (string) ($filters['city_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['city_name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="sr-only" for="status">Account status</label>
                <select id="status" name="status">
                    <option value="">Any status</option>
                    <?php foreach (['active', 'blocked'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(label($s)) ?></option>
                    <?php endforeach; ?>
                </select>

                <label class="sr-only" for="available">Availability</label>
                <select id="available" name="available">
                    <option value="">Any availability</option>
                    <option value="1" <?= ($filters['available'] ?? '') === '1' ? 'selected' : '' ?>>Available (ON)</option>
                    <option value="0" <?= ($filters['available'] ?? '') === '0' ? 'selected' : '' ?>>Unavailable (OFF)</option>
                </select>

                <label class="sr-only" for="eligible">Eligibility</label>
                <select id="eligible" name="eligible">
                    <option value="">Any eligibility</option>
                    <option value="yes" <?= ($filters['eligible'] ?? '') === 'yes' ? 'selected' : '' ?>>Eligible now</option>
                    <option value="no" <?= ($filters['eligible'] ?? '') === 'no' ? 'selected' : '' ?>>Not eligible</option>
                </select>

                <div class="adm-filter-actions">
                    <button class="btn btn-outline btn-sm" type="submit">Apply</button>
                    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/donors')) ?>">Reset</a>
                </div>
            </form>

            <div class="table-wrap">
                <table class="data-table" id="donor-records">
                    <thead>
                        <tr>
                            <th scope="col"><a href="<?= e(sortUrl('name', $sort, $dir)) ?>">Donor<?= sortMark('name', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('blood', $sort, $dir)) ?>">Blood<?= sortMark('blood', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('city', $sort, $dir)) ?>">City<?= sortMark('city', $sort, $dir) ?></a></th>
                            <th scope="col">Phone</th>
                            <th scope="col">Availability</th>
                            <th scope="col">Eligibility</th>
                            <th scope="col"><a href="<?= e(sortUrl('last', $sort, $dir)) ?>">Last donation<?= sortMark('last', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('total', $sort, $dir)) ?>">Donations<?= sortMark('total', $sort, $dir) ?></a></th>
                            <th scope="col">Account</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$rows): ?>
                            <tr><td colspan="10" class="muted">No donors match these filters.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($rows as $d): ?>
                            <?php require BASE_PATH . '/templates/admin/partials/donor_row.php'; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
        </div>
    </div>
</section>