<?php
/** @var array $hospital */
/** @var bool $canPost */
/** @var array $errors */
/** @var array $old */
/** @var string[] $groups */
?>
<style>
    .cr-layout { display: grid; gap: 1.1rem; grid-template-columns: 1fr; margin: 1.25rem 0; }
    .cr-tips { background: var(--navy); color: #cbd5e1; border: 0; }
    .cr-tips h2 { color: #fff; font-size: 1.1rem; }
    .cr-tips li { margin-bottom: 0.6rem; }
    @media (min-width: 960px) { .cr-layout { grid-template-columns: 2fr 1fr; } }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>New blood request</h1>
                <p class="muted">Matching donors are notified immediately. Donor phone numbers stay hidden until a donor accepts.</p>
            </div>
        </div>

        <div class="cr-layout">
            <div class="form-card" style="margin:0">
                <?php if (!$canPost): ?>
                    <div class="notice notice-warn">You cannot post requests right now (verification or trust score).</div>
                <?php else: ?>
                    <form method="post" action="<?= e(url('hospital/request/new')) ?>" class="form-stack" novalidate data-validate>
                        <?= \DonorNexa\Core\Csrf::field() ?>
                        <div class="form-grid">
                            <div class="field">
                                <label for="blood_group">Blood group needed</label>
                                <select id="blood_group" name="blood_group" required<?= invalidAttr($errors, 'blood_group') ?>>
                                    <option value="">Select</option>
                                    <?php foreach ($groups as $g): ?>
                                        <option value="<?= e($g) ?>" <?= ($old['blood_group'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= fieldError($errors, 'blood_group') ?>
                            </div>
                            <div class="field">
                                <label for="units_needed">Units needed</label>
                                <input id="units_needed" name="units_needed" type="number" min="1" max="20" required value="<?= oldVal($old, 'units_needed', '1') ?>"<?= invalidAttr($errors, 'units_needed') ?>>
                                <?= fieldError($errors, 'units_needed') ?>
                            </div>
                            <div class="field">
                                <label for="urgency">Urgency</label>
                                <select id="urgency" name="urgency" required<?= invalidAttr($errors, 'urgency') ?>>
                                    <?php foreach (['critical' => 'Critical', 'urgent' => 'Urgent', 'normal' => 'Normal'] as $val => $lab): ?>
                                        <option value="<?= e($val) ?>" <?= ($old['urgency'] ?? 'urgent') === $val ? 'selected' : '' ?>><?= e($lab) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= fieldError($errors, 'urgency') ?>
                            </div>
                            <div class="field">
                                <label for="required_by">Required by</label>
                                <input id="required_by" name="required_by" type="datetime-local" required value="<?= oldVal($old, 'required_by') ?>"<?= invalidAttr($errors, 'required_by') ?>>
                                <?= fieldError($errors, 'required_by') ?>
                            </div>
                            <div class="field">
                                <label for="ward">Ward <span class="hint">(optional)</span></label>
                                <input id="ward" name="ward" maxlength="80" value="<?= oldVal($old, 'ward') ?>"<?= invalidAttr($errors, 'ward') ?>>
                                <?= fieldError($errors, 'ward') ?>
                            </div>
                            <div class="field field-full">
                                <label for="notes">Notes <span class="hint">(optional, no patient names)</span></label>
                                <textarea id="notes" name="notes" rows="3" maxlength="500"<?= invalidAttr($errors, 'notes') ?>><?= oldVal($old, 'notes') ?></textarea>
                                <?= fieldError($errors, 'notes') ?>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-lg" type="submit">Post request and notify donors</button>
                    </form>
                <?php endif; ?>
            </div>

            <aside class="card cr-tips">
                <h2>Before you post</h2>
                <ul>
                    <li>Critical requests widen the donor pool automatically.</li>
                    <li>You can keep only a limited number of critical requests open at a time.</li>
                    <li>Donor phone numbers are revealed only after the donor accepts.</li>
                    <li>Cancelling a request without a reason lowers your trust score.</li>
                </ul>
            </aside>
        </div>
    </div>
</section>