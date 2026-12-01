<?php
/** @var array $profile */
/** @var array $eligibility */
/** @var int $openCount */
/** @var array $notifications */
/** @var array $badges */

$on       = (int) $profile['is_available'] === 1;
$total    = (int) $profile['total_donations'];
$nextDate = $eligibility['next_date'] ?? null;

// Medal styling for the three CEP badges (1st, 5th and 10th donation).
$medalTones = ['gold', 'silver', 'bronze'];
$medalNums  = ['1', '5', '10'];
?>
<style>
    .dn-kpis { display: grid; gap: 1rem; grid-template-columns: 1fr; margin: 1.25rem 0; }
    .dn-kpi {
        display: flex; align-items: center; gap: 1rem;
        background: #fff; border: 1px solid var(--line); border-radius: var(--radius);
        box-shadow: var(--shadow-sm); padding: 1.2rem 1.3rem;
    }
    .dn-kpi-icon {
        display: inline-grid; place-items: center; flex-shrink: 0;
        width: 52px; height: 52px; border-radius: 16px;
        background: var(--red-soft); color: var(--red);
    }
    .dn-kpi-icon.is-green { background: var(--success-soft); color: var(--success); }
    .dn-kpi-icon.is-blue  { background: var(--blue-soft); color: var(--blue); }
    .dn-kpi-label { color: var(--muted); font-size: 0.85rem; }
    .dn-kpi-value { font-size: 1.15rem; font-weight: 800; color: var(--navy); }

    .switch {
        display: inline-flex; align-items: center; gap: 0.7rem;
        padding: 0.5rem 1rem; border: 1px solid var(--line); border-radius: 999px;
        background: #fff; color: var(--navy); font: inherit; cursor: pointer;
    }
    .switch-track {
        position: relative; width: 46px; height: 26px; border-radius: 999px;
        background: #cbd5e1; transition: background 0.2s;
    }
    .switch-knob {
        position: absolute; top: 3px; left: 3px; width: 20px; height: 20px;
        border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        transition: transform 0.2s;
    }
    .switch.is-on .switch-track { background: var(--success); }
    .switch.is-on .switch-knob { transform: translateX(20px); }
    .switch-text { font-weight: 600; }

    .medal-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; text-align: center; }
    .medal {
        display: inline-grid; place-items: center; margin: 0 auto 0.35rem;
        width: 58px; height: 58px; border-radius: 50%;
        color: #fff; font-weight: 800; font-size: 1.2rem;
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
    }
    .medal.is-gold   { background: linear-gradient(145deg, #ffd76a, #e0a100); }
    .medal.is-silver { background: linear-gradient(145deg, #dfe5ec, #8b97a6); }
    .medal.is-bronze { background: linear-gradient(145deg, #e7a96f, #a8612b); }
    .medal.is-locked { background: #e5e9f0; color: #94a3b8; box-shadow: none; }
    .medal-label { font-size: 0.8rem; color: var(--muted); }

    .thanks {
        display: flex; align-items: center; gap: 0.75rem; margin-top: 1.1rem;
        padding: 1rem 1.25rem; border-radius: var(--radius);
        background: linear-gradient(90deg, #eef4ff, #fff5f6);
        border: 1px solid var(--line); color: var(--navy); font-weight: 600;
    }
    .thanks .icon { color: var(--red); width: 24px; height: 24px; }

    @media (min-width: 720px) {
        .dn-kpis { grid-template-columns: repeat(3, 1fr); }
    }
</style>

<section class="section">
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Donor Dashboard</h1>
                <p class="muted">Your contribution makes a difference, <?= e($profile['name']) ?>.
                    Blood group <span class="blood-chip"><?= e($profile['blood_group']) ?></span>
                    &middot; <?= e($profile['city_name']) ?></p>
            </div>

            <form method="post" action="<?= e(url('donor/availability')) ?>" class="inline-form">
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="available" value="<?= $on ? '0' : '1' ?>">
                <button type="submit" class="switch <?= $on ? 'is-on' : '' ?>"
                        role="switch" aria-checked="<?= $on ? 'true' : 'false' ?>"
                        aria-label="Availability: <?= $on ? 'on' : 'off' ?>. Click to switch <?= $on ? 'off' : 'on' ?>.">
                    <span class="switch-track" aria-hidden="true"><span class="switch-knob"></span></span>
                    <span class="switch-text">Availability <strong><?= $on ? 'ON' : 'OFF' ?></strong></span>
                </button>
            </form>
        </div>

        <div class="dn-kpis">
            <article class="dn-kpi">
                <span class="dn-kpi-icon" aria-hidden="true"><?= icon('drop') ?></span>
                <div>
                    <div class="dn-kpi-label">Last donation</div>
                    <div class="dn-kpi-value"><?= $profile['last_donation_date'] ? e(fmtDate($profile['last_donation_date'])) : 'Never' ?></div>
                </div>
            </article>

            <article class="dn-kpi">
                <span class="dn-kpi-icon is-green" aria-hidden="true"><?= icon('clock') ?></span>
                <div>
                    <div class="dn-kpi-label">Eligible again on</div>
                    <div class="dn-kpi-value"><?= $nextDate ? e(fmtDate($nextDate)) : 'Now' ?></div>
                </div>
            </article>

            <article class="dn-kpi">
                <span class="dn-kpi-icon is-blue" aria-hidden="true"><?= icon('clipboard') ?></span>
                <div>
                    <div class="dn-kpi-label">Open requests for you</div>
                    <div class="dn-kpi-value"><?= (int) $openCount ?></div>
                </div>
            </article>
        </div>

        <div class="dash-grid">
            <article class="card dash-main">
                <h2>Matched requests</h2>
                <p class="muted">
                    <?php if ($openCount > 0): ?>
                        You have <strong><?= (int) $openCount ?></strong> open request(s) waiting for your answer.
                    <?php else: ?>
                        No open requests right now. Keep your availability ON.
                    <?php endif; ?>
                </p>
                <p><a class="btn btn-primary btn-sm" href="<?= e(url('donor/requests')) ?>">View and respond</a></p>
            </article>

            <article class="card">
                <h2>Eligibility</h2>
                <?php if ($eligibility['eligible']): ?>
                    <div class="notice notice-ok">You are eligible to donate and receive requests.</div>
                <?php else: ?>
                    <div class="notice notice-warn">
                        <p>You are not eligible right now:</p>
                        <ul>
                            <?php foreach ($eligibility['reasons'] as $reason): ?>
                                <li><?= e($reason) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card">
                <h2>Your badges</h2>
                <div class="medal-row">
                    <?php foreach ($badges as $i => $badge): ?>
                        <div>
                            <span class="medal <?= $badge['earned'] ? 'is-' . $medalTones[$i] : 'is-locked' ?>"
                                  aria-hidden="true"><?= e($medalNums[$i] ?? '') ?></span>
                            <div class="medal-label">
                                <?= e($badge['label']) ?>
                                <?= $badge['earned'] ? '' : '<span class="sr-only">(locked)</span>' ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

            <article class="card">
                <h2>Notifications</h2>
                <?php if (!$notifications): ?>
                    <p class="muted">No notifications yet.</p>
                <?php else: ?>
                    <ul class="notif-list">
                        <?php foreach ($notifications as $n): ?>
                            <li class="<?= $n['is_read'] ? '' : 'is-unread' ?>">
                                <?= e($n['message']) ?>
                                <span class="muted small"><?= e(fmtDateTime($n['created_at'])) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        </div>

        <div class="thanks" role="note">
            <?= icon('heart') ?>
            <span>
                <?= $total > 0
                    ? 'Thank you for being a life saver. You have donated ' . $total . ' time(s).'
                    : 'Thank you for joining. Your first donation can make a real difference.' ?>
            </span>
        </div>
    </div>
</section>