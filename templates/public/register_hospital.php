<?php
/** @var array $errors  @var array $old  @var array $cities */
?>
<section class="section">
    <div class="container narrow">
        <div class="form-card">
            <div class="section-head center">
                <span class="brand-mark" aria-hidden="true"><?= icon('hospital') ?></span>
                <h1>Hospital registration</h1>
                <p class="muted">Your account stays pending until an administrator verifies your licence.</p>
            </div>

            <form method="post" action="<?= e(url('register/hospital')) ?>" enctype="multipart/form-data"
                  class="form-stack" novalidate data-validate>
                <?= \DonorNexa\Core\Csrf::field() ?>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Contact person name</label>
                        <input id="name" name="name" required maxlength="100" value="<?= oldVal($old, 'name') ?>"<?= invalidAttr($errors, 'name') ?>>
                        <?= fieldError($errors, 'name') ?>
                    </div>
                    <div class="field">
                        <label for="email">Official email</label>
                        <input id="email" name="email" type="email" required maxlength="150" value="<?= oldVal($old, 'email') ?>"<?= invalidAttr($errors, 'email') ?>>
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
                        <label for="hospital_name">Hospital name</label>
                        <input id="hospital_name" name="hospital_name" required maxlength="150" value="<?= oldVal($old, 'hospital_name') ?>"<?= invalidAttr($errors, 'hospital_name') ?>>
                        <?= fieldError($errors, 'hospital_name') ?>
                    </div>
                    <div class="field">
                        <label for="licence_no">Licence number</label>
                        <input id="licence_no" name="licence_no" required maxlength="60" value="<?= oldVal($old, 'licence_no') ?>"<?= invalidAttr($errors, 'licence_no') ?>>
                        <?= fieldError($errors, 'licence_no') ?>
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
                        <label for="address">Address <span class="hint">(optional)</span></label>
                        <input id="address" name="address" maxlength="255" value="<?= oldVal($old, 'address') ?>">
                    </div>
                    <div class="field field-full">
                        <label for="licence">Licence document <span class="hint">(PDF, max 5 MB)</span></label>
                        <input id="licence" name="licence" type="file" accept="application/pdf" required<?= invalidAttr($errors, 'licence') ?>>
                        <?= fieldError($errors, 'licence') ?>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg" type="submit">Submit for verification</button>
            </form>

            <p class="muted small center">Registering as a donor instead? <a href="<?= e(url('register/donor')) ?>">Donor registration</a></p>
        </div>
    </div>
</section>