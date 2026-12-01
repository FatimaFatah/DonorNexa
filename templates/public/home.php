<?php
/** @var array $stats */
/** @var array $emergencies */

$statCards = [
    ['key' => 'donors',          'label' => 'Registered Donors', 'icon' => 'users'],
    ['key' => 'hospitals',       'label' => 'Verified Hospitals', 'icon' => 'hospital'],
    ['key' => 'active_requests', 'label' => 'Active Requests',    'icon' => 'megaphone'],
    ['key' => 'units_fulfilled', 'label' => 'Units Fulfilled',    'icon' => 'heart'],
];
?>
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <h1>
                <span class="hero-line">Connect. Donate.</span>
                <span class="hero-line accent">Save Lives.</span>
            </h1>
            <p class="lead">A secure platform that links verified donors with patients in need, in real time.</p>

            <div class="cta-row">
                <a class="btn btn-primary btn-lg" href="<?= e(url('register/donor')) ?>">
                    <?= icon('drop') ?> Donate Blood <?= icon('arrow', 'icon-sm') ?>
                </a>
                <a class="btn btn-outline-navy btn-lg" href="<?= e(url('')) ?>#statistics">View Live Stats</a>
            </div>

            <svg class="hero-pulse" viewBox="0 0 320 60" aria-hidden="true" focusable="false"
                 style="display:block;width:100%;max-width:340px;margin-top:1.6rem;">
                <polyline points="0,30 90,30 105,12 120,48 135,20 150,30 320,30"
                          fill="none" stroke="#e0202f" stroke-width="2.5"
                          stroke-linejoin="round" stroke-linecap="round" opacity="0.55"/>
            </svg>
        </div>

        <div class="hero-media">
            <img src="<?= e(asset('img/hero-hands.jpg')) ?>"
                 alt="Two hands cupping a blood drop with a white medical cross"
                 width="512" height="444" loading="eager">
        </div>
    </div>
</section>

<section class="stats-bar" id="statistics" aria-label="Live statistics">
    <div class="container stats-grid">
        <?php foreach ($statCards as $card): ?>
            <article class="stat-item">
                <span class="stat-icon"><?= icon($card['icon']) ?></span>
                <div>
                    <span class="stat-value" data-stat="<?= e($card['key']) ?>"><?= number_format($stats[$card['key']]) ?></span>
                    <span class="stat-label"><?= e($card['label']) ?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <p class="stats-status" id="stats-status" aria-live="polite"></p>
</section>

<section class="section" id="emergencies">
    <div class="container">
        <div class="emergency-panel">
            <div class="panel-head">
                <h2><?= icon('megaphone') ?> Active Emergencies</h2>
                <span class="muted small">Blood group, city and time left only</span>
            </div>

            <?php if (empty($emergencies)): ?>
                <div class="empty-state">No open emergencies right now. Thank you for keeping the community ready.</div>
            <?php else: ?>
                <ul class="emergency-list">
                    <?php foreach ($emergencies as $req): ?>
                        <li class="emergency-row">
                            <span class="pill pill-<?= e($req['urgency']) ?>"><?= e(ucfirst($req['urgency'])) ?></span>
                            <span class="blood-chip"><?= e($req['blood_group']) ?></span>
                            <span class="emergency-meta">
                                <strong><?= e($req['city_name']) ?></strong>
                                <span class="muted small"><?= (int) $req['units_remaining'] ?> unit(s) needed</span>
                            </span>
                            <span class="countdown" data-seconds="<?= (int) $req['seconds_left'] ?>">
                                <?= icon('clock', 'icon-sm') ?>
                                <span class="countdown-text"><?= e(gmdate('H:i:s', max(0, (int) $req['seconds_left']))) ?></span>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section section-alt" id="how-it-works">
    <div class="container">
        <div class="section-head center">
            <h2>How DonorNexa Works</h2>
            <p class="muted">Three simple steps from emergency request to a matched donor.</p>
        </div>
        <div class="steps-grid">
            <article class="step-card">
                <span class="step-no">1</span>
                <h3>Register</h3>
                <p>Donors and hospitals sign up. Hospitals are verified by an administrator before they can post requests.</p>
            </article>
            <article class="step-card">
                <span class="step-no">2</span>
                <h3>Match</h3>
                <p>The system finds eligible donors by blood group compatibility, city, availability and donation cool-down.</p>
            </article>
            <article class="step-card">
                <span class="step-no">3</span>
                <h3>Respond</h3>
                <p>Donors accept or decline. Contact details are shared only after a donor accepts.</p>
            </article>
        </div>
    </div>
</section>