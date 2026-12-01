<?php
/** @var array $profile */
/** @var array $errors */
/** @var array $old */
/** @var array $cities */
/** @var array $cfg */
?>
<section class="section">
    <div class="container narrow">
        <div class="page-head">
            <div>
                <h1>My profile</h1>
                <p class="muted">Blood group and date of birth are medical records and can only be changed by the hospital.</p>
            </div>
        </div>

        <div class="form-card">
            <div class="profile-head">
                <?php if (!empty($profile['photo'])): ?>
                    <img class="avatar" src="<?= e(url($profile['photo'])) ?>" alt="Your profile photo" width="96" height="96">
                <?php else: ?>
                    <span class="avatar avatar-placeholder" aria-hidden="true"><?= icon('user', 'icon-lg') ?></span>
                <?php endif; ?>
                <div>
                    <p><strong>Blood group:</strong> <?= e($profile['blood_group']) ?> &middot; <strong>Date of birth:</strong> <?= e(fmtDate($profile['dob'])) ?></p>
                    <p class="muted small">Email: <?= e($profile['email']) ?></p>
                </div>
            </div>

            <form method="post" action="<?= e(url('donor/profile')) ?>" enctype="multipart/form-data"
                  class="form-stack" novalidate data-validate>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" required maxlength="100" value="<?= oldVal($old, 'name') ?>"<?= invalidAttr($errors, 'name') ?>>
                        <?= fieldError($errors, 'name') ?>
                    </div>
                    <div class="field">
                        <label for="city_id">City</label>
                        <select id="city_id" name="city_id" required<?= invalidAttr($errors, 'city_id') ?>>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= (string) ($old['city_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['city_name']) ?>, <?= e($c['province']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'city_id') ?>
                    </div>
                    <div class="field">
                        <label for="phone">Mobile number</label>
                        <input id="phone" name="phone" inputmode="numeric" placeholder="03XX-XXXXXXX" pattern="03\d{2}-\d{7}" required value="<?= oldVal($old, 'phone') ?>"<?= invalidAttr($errors, 'phone') ?>>
                        <?= fieldError($errors, 'phone') ?>
                    </div>
                    <div class="field">
                        <label for="weight">Weight (kg)</label>
                        <input id="weight" name="weight" type="number" step="0.5" min="<?= (int) $cfg['min_weight'] ?>" max="250" required value="<?= oldVal($old, 'weight') ?>"<?= invalidAttr($errors, 'weight') ?>>
                        <?= fieldError($errors, 'weight') ?>
                    </div>
                    <div class="field">
                        <label for="cnic">CNIC</label>
                        <input id="cnic" name="cnic" placeholder="#####-#######-#" pattern="\d{5}-\d{7}-\d" value="<?= oldVal($old, 'cnic') ?>"<?= invalidAttr($errors, 'cnic') ?>>
                        <?= fieldError($errors, 'cnic') ?>
                    </div>
                    <div class="field field-full">
                        <label for="photo">Replace profile photo <span class="hint">(JPG or PNG, max 2 MB)</span></label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png"<?= invalidAttr($errors, 'photo') ?>>
                        <?= fieldError($errors, 'photo') ?>
                    </div>
                </div>
                <button class="btn btn-primary btn-lg" type="submit">Save changes</button>
            </form>
        </div>
    </div>
</section>