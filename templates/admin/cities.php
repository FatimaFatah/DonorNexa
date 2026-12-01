<?php
/** @var array $cities */
?>
<style>
    .adm-card { padding: 1.1rem; }
    .adm-add-form { display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end; margin-bottom: 1.25rem; }
    .adm-add-form .field { flex: 1 1 200px; }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Cities</h1>
                <p class="muted">Cities appear in donor and hospital registration. A city in use cannot be deleted.</p>
            </div>
        </div>

        <div class="card adm-card">
            <form method="post" action="<?= e(url('admin/cities')) ?>" class="adm-add-form" novalidate>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <div class="field">
                    <label for="city_name">City</label>
                    <input id="city_name" name="city_name" required maxlength="80">
                </div>
                <div class="field">
                    <label for="province">Province</label>
                    <input id="province" name="province" required maxlength="60" placeholder="e.g. Sindh">
                </div>
                <button class="btn btn-primary" type="submit"><?= icon('plus', 'icon-sm') ?> Add city</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">City</th>
                            <th scope="col">Province</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cities as $c): ?>
                            <tr>
                                <td><?= e($c['city_name']) ?></td>
                                <td><?= e($c['province']) ?></td>
                                <td>
                                    <form method="post" action="<?= e(url('admin/cities/delete')) ?>" class="inline-form"
                                          onsubmit="return confirm('Delete this city?');">
                                        <?= \DonorNexa\Core\Csrf::field() ?>
                                        <input type="hidden" name="city_id" value="<?= (int) $c['id'] ?>">
                                        <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>