<?php
/** @var array $stock */
?>
<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Blood inventory</h1>
                <p class="muted">Units currently in stock at your hospital, by blood group. The chart shows saved values.</p>
            </div>
        </div>

        <div class="dash-grid">
            <form method="post" action="<?= e(url('hospital/inventory')) ?>" class="card dash-main" novalidate>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <h2>Update stock</h2>
                <div class="inventory-grid">
                    <?php foreach ($stock as $row): ?>
                        <div class="field">
                            <label for="units-<?= e($row['code']) ?>">
                                <span class="blood-chip"><?= e($row['code']) ?></span> units
                            </label>
                            <input id="units-<?= e($row['code']) ?>" name="units[<?= e($row['code']) ?>]" type="number"
                                   min="0" max="9999" inputmode="numeric" value="<?= (int) $row['units_available'] ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="btn btn-primary btn-lg" type="submit">Save inventory</button>
            </form>

            <article class="card">
                <h2>Stock overview</h2>
                <?php require BASE_PATH . '/templates/hospital/partials/blood_donut.php'; ?>
            </article>
        </div>
    </div>
</section>