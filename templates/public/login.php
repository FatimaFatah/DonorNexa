<?php
/** @var array $errors */
/** @var array $old */
?>
<section class="section">
    <div class="container narrow">
        <div class="form-card">
            <div class="section-head center">
                <span class="brand-mark" aria-hidden="true"><?= icon('drop') ?></span>
                <h1>Welcome back</h1>
                <p class="muted">Sign in to your DonorNexa account to continue.</p>
            </div>

            <?php if (!empty($errors['form'])): ?>
                <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('login')) ?>" class="form-stack" novalidate data-validate>
                <?= \DonorNexa\Core\Csrf::field() ?>

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" required autocomplete="username"
                           value="<?= oldVal($old, 'email') ?>" maxlength="150">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password">
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1"> Remember me on this device
                </label>

                <button class="btn btn-primary btn-lg" type="submit">Login</button>
            </form>

            <p class="muted small center">New here? <a href="<?= e(url('register')) ?>">Create an account</a></p>

            <?php if (APP_DEBUG): ?>
                <details class="demo-accounts">
                    <summary>Demo accounts (development only)</summary>
                    <ul>
                        <li>Admin: <code>admin@donornexa.pk</code></li>
                        <li>Hospital: <code>hospital1@donornexa.pk</code> to <code>hospital4@donornexa.pk</code></li>
                        <li>Donor: <code>donor01@mail.pk</code> to <code>donor30@mail.pk</code></li>
                        <li>Password for all: <code>password</code></li>
                    </ul>
                </details>
            <?php endif; ?>
        </div>
    </div>
</section>