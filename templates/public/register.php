<?php
/** @var array $errors */
?>
<section class="section">
    <div class="container">
        <div class="section-head center">
            <h1>Join DonorNexa</h1>
            <p class="muted">Choose how you want to take part. Both options take only a few minutes.</p>
        </div>

        <div class="card-grid register-choice">
            <article class="card">
                <span class="step-no" aria-hidden="true"><?= icon('drop') ?></span>
                <h2>I want to donate</h2>
                <p class="muted">Register as a donor. You will be notified when a verified hospital near you needs your blood group.</p>
                <a class="btn btn-primary" href="<?= e(url('register/donor')) ?>">Register as donor</a>
            </article>

            <article class="card">
                <span class="step-no" aria-hidden="true"><?= icon('hospital') ?></span>
                <h2>I represent a hospital</h2>
                <p class="muted">Register your hospital with its licence. An administrator verifies it before you can post requests.</p>
                <a class="btn btn-outline-navy" href="<?= e(url('register/hospital')) ?>">Register hospital</a>
            </article>
        </div>

        <p class="muted small center">Already registered? <a href="<?= e(url('login')) ?>">Login here</a></p>
    </div>
</section>