<?php
/** @var array $errors  @var array $old  @var string[] $groups  @var array $cities  @var array $cfg */
?>
<section class="section">
    <div class="container narrow">
        <div class="form-card">
            <div class="section-head center">
                <span class="brand-mark" aria-hidden="true"><?= icon('drop') ?></span>
                <h1>Donor registration</h1>
                <p class="muted">Ages <?= (int) $cfg['min_age'] ?> to <?= (int) $cfg['max_age'] ?>, weight at least <?= (int) $cfg['min_weight'] ?> kg.</p>
            </div>

            <form method="post" action="<?= e(url('register/donor')) ?>" enctype="multipart/form-data"
                  class="form-stack" novalidate data-validate>
                <?= \DonorNexa\Core\Csrf::field() ?>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name</label>
                        <input id="name" name="name" required maxlength="100" value="<?= oldVal($old, 'name') ?>"<?= invalidAttr($errors, 'name') ?>>
                        <?= fieldError($errors, 'name') ?>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required maxlength="150" autocomplete="email"
                               value="<?= oldVal($old, 'email') ?>"<?= invalidAttr($errors, 'email') ?>>
                        <?= fieldError($errors, 'email') ?>
                    </div>
                    <div class="field">
                        <label for="password">Password <span class="hint">(min. 8 characters)</span></label>
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"<?= invalidAttr($errors, 'password') ?>>
                        <?= fieldError($errors, 'password') ?>
                    </div>
                    <div class="field">
                        <label for="confirm_password">Confirm password</label>
                        <input id="confirm_password" name="confirm_password" type="password" required autocomplete="new-password"<?= invalidAttr($errors, 'confirm_password') ?>>
                        <?= fieldError($errors, 'confirm_password') ?>
                    </div>
                    <div class="field">
                        <label for="blood_group">Blood group</label>
                        <select id="blood_group" name="blood_group" required<?= invalidAttr($errors, 'blood_group') ?>>
                            <option value="">Select</option>
                            <?php foreach ($groups as $g): ?>
                                <option value="<?= e($g) ?>" <?= ($old['blood_group'] ?? '') === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'blood_group') ?>
                    </div>
                    <div class="field">
                        <label for="dob">Date of birth</label>
                        <input id="dob" name="dob" type="date" required value="<?= oldVal($old, 'dob') ?>"<?= invalidAttr($errors, 'dob') ?>>
                        <?= fieldError($errors, 'dob') ?>
                    </div>
                    <div class="field">
                        <label for="weight">Weight (kg)</label>
                        <input id="weight" name="weight" type="number" step="0.5" min="<?= (int) $cfg['min_weight'] ?>" max="250" required value="<?= oldVal($old, 'weight') ?>"<?= invalidAttr($errors, 'weight') ?>>
                        <?= fieldError($errors, 'weight') ?>
                    </div>
                    <div class="field">
                        <label for="city_id">City</label>
                        <select id="city_id" name="city_id" required<?= invalidAttr($errors, 'city_id') ?>>
                            <option value="">Select city</option>
                            <?php foreach ($cities as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= (string) ($old['city_id'] ?? '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['city_name']) ?>, <?= e($c['province']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= fieldError($errors, 'city_id') ?>
                    </div>
                    <div class="field">
                        <label for="phone">Mobile number</label>
                        <input id="phone" name="phone" inputmode="numeric" placeholder="03XX-XXXXXXX" pattern="03\d{2}-\d{7}" required value="<?= oldVal($old, 'phone') ?>"<?= invalidAttr($errors, 'phone') ?>>
                        <p class="hint">Shared with a hospital only after you accept a request.</p>
                        <?= fieldError($errors, 'phone') ?>
                    </div>
                    <div class="field">
                        <label for="cnic">CNIC <span class="hint">(optional)</span></label>
                        <input id="cnic" name="cnic" placeholder="#####-#######-#" pattern="\d{5}-\d{7}-\d" value="<?= oldVal($old, 'cnic') ?>"<?= invalidAttr($errors, 'cnic') ?>>
                        <?= fieldError($errors, 'cnic') ?>
                    </div>
                    <div class="field field-full">
                        <label for="photo">Profile photo <span class="hint">(JPG or PNG, max 2 MB)</span></label>
                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png"<?= invalidAttr($errors, 'photo') ?>>
                        <?= fieldError($errors, 'photo') ?>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg" type="submit">Create donor account</button>
            </form>

            <p class="muted small center">Registering a hospital instead? <a href="<?= e(url('register/hospital')) ?>">Hospital registration</a></p>
        </div>
    </div>
</section>