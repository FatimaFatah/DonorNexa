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
    .live-search { margin-top: 1.25rem; }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Users</h1>
                <p class="muted">Block or unblock accounts. Blocked users are logged out immediately.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="get" class="filter-bar" role="search">
                <label class="sr-only" for="q">Search users</label>
                <input id="q" name="q" type="search" placeholder="Name or email" value="<?= oldVal($filters, 'q') ?>">
                <label class="sr-only" for="role">Role</label>
                <select id="role" name="role">
                    <option value="">All roles</option>
                    <?php foreach (['donor', 'hospital', 'admin'] as $r): ?>
                        <option value="<?= e($r) ?>" <?= ($filters['role'] ?? '') === $r ? 'selected' : '' ?>><?= e(label($r)) ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="sr-only" for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (['active', 'pending', 'blocked'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>><?= e(label($s)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline btn-sm" type="submit">Filter</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col"><a href="<?= e(sortUrl('name', $sort, $dir)) ?>">Name<?= sortMark('name', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('email', $sort, $dir)) ?>">Email<?= sortMark('email', $sort, $dir) ?></a></th>
                            <th scope="col"><a href="<?= e(sortUrl('role', $sort, $dir)) ?>">Role<?= sortMark('role', $sort, $dir) ?></a></th>
                            <th scope="col">Details</th>
                            <th scope="col">Status</th>
                            <th scope="col"><a href="<?= e(sortUrl('joined', $sort, $dir)) ?>">Joined<?= sortMark('joined', $sort, $dir) ?></a></th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $u): ?>
                            <?php require BASE_PATH . '/templates/admin/partials/user_row.php'; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php require BASE_PATH . '/templates/partials/pager.php'; ?>
        </div>

        <section class="card adm-card live-search" aria-labelledby="donor-search-title">
            <h2 id="donor-search-title">Live donor search</h2>
            <p class="muted small">Results appear as you type. Search by name, blood group or city.</p>
            <label for="donor-search">Search donors</label>
            <input id="donor-search" type="search" data-donor-search autocomplete="off" placeholder="Type at least 2 characters">
            <div id="donor-results" class="table-wrap" aria-live="polite"></div>
        </section>
    </div>
</section>