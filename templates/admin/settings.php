<?php
/** @var array $settings */
/** @var array $definitions */
/** @var array $errors */
?>
<style>
    .adm-card { padding: 1.75rem; }
    .adm-setting-note {
        display: flex; gap: 0.6rem; align-items: flex-start;
        background: var(--blue-soft); color: var(--navy);
        border: 1px solid #c9dcfb; border-radius: var(--radius-sm);
        padding: 0.85rem 1rem; margin-bottom: 1.25rem; font-size: 0.92rem;
    }
    .adm-setting-note .icon { color: var(--blue); }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>System settings</h1>
                <p class="muted">These values drive eligibility, the matching pool and hospital limits.</p>
            </div>
        </div>

        <div class="card adm-card">
            <div class="adm-setting-note" role="note">
                <?= icon('shield') ?>
                <span>Changes apply immediately to new matches and eligibility checks.</span>
            </div>

            <form method="post" action="<?= e(url('admin/settings')) ?>" class="form-stack" novalidate>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <div class="form-grid">
                    <?php foreach ($definitions as $key => $def): ?>
                        <div class="field">
                            <label for="<?= e($key) ?>"><?= e($def['label']) ?></label>
                            <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="number" inputmode="numeric"
                                   min="<?= (int) $def['min'] ?>" max="<?= (int) $def['max'] ?>" required
                                   value="<?= e($settings[$key] ?? '') ?>"<?= invalidAttr($errors, $key) ?>>
                            <p class="hint">Allowed: <?= (int) $def['min'] ?> to <?= (int) $def['max'] ?></p>
                            <?= fieldError($errors, $key) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="btn btn-primary btn-lg" type="submit">Save settings</button>
            </form>
        </div>
    </div>
</section>