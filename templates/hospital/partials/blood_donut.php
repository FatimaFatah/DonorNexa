<?php
/**
 * Blood inventory donut chart drawn in SVG from live database values.
 * Used on the hospital dashboard and the inventory page.
 *
 * @var array $stock  Rows with code (blood group) and units_available
 */

$donutColors = [
    'A+'  => '#e0202f',
    'A-'  => '#f97316',
    'B+'  => '#2b6fe0',
    'B-'  => '#0ea5e9',
    'AB+' => '#8b5cf6',
    'AB-' => '#a855f7',
    'O+'  => '#12a150',
    'O-'  => '#84cc16',
];

$donutTotal  = array_sum(array_map(fn ($row) => (int) $row['units_available'], $stock));
$donutRadius = 40;
$donutLength = 2 * M_PI * $donutRadius;
$donutStart  = 0.0;
?>
<style>
    .donut-wrap { display: flex; flex-wrap: wrap; gap: 1rem 1.5rem; align-items: center; justify-content: center; }
    .donut { width: 180px; height: 180px; flex-shrink: 0; }
    .donut-total { font-size: 22px; font-weight: 800; fill: #13223d; }
    .donut-unit { font-size: 9px; fill: #64748b; }
    .donut-legend { list-style: none; margin: 0; padding: 0; display: grid; gap: 0.35rem; min-width: 150px; }
    .donut-legend li { display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; }
    .donut-swatch { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }
    .donut-legend strong { margin-left: auto; color: var(--navy); }
</style>

<div class="donut-wrap">
    <svg class="donut" viewBox="0 0 120 120" role="img"
         aria-label="Blood inventory: <?= (int) $donutTotal ?> units in total">
        <circle cx="60" cy="60" r="<?= $donutRadius ?>" fill="none" stroke="#eef2f7" stroke-width="16"/>

        <?php if ($donutTotal > 0): ?>
            <?php foreach ($stock as $row): ?>
                <?php
                $units = (int) $row['units_available'];
                if ($units <= 0) {
                    continue;
                }
                $segment = $units / $donutTotal * $donutLength;
                $color   = $donutColors[$row['code']] ?? '#64748b';
                ?>
                <circle cx="60" cy="60" r="<?= $donutRadius ?>" fill="none"
                        stroke="<?= e($color) ?>" stroke-width="16"
                        stroke-dasharray="<?= round($segment, 2) ?> <?= round($donutLength - $segment, 2) ?>"
                        stroke-dashoffset="<?= round(-$donutStart, 2) ?>"
                        transform="rotate(-90 60 60)"/>
                <?php $donutStart += $segment; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <text x="60" y="58" text-anchor="middle" class="donut-total"><?= (int) $donutTotal ?></text>
        <text x="60" y="74" text-anchor="middle" class="donut-unit">Units</text>
    </svg>

    <ul class="donut-legend">
        <?php foreach ($stock as $row): ?>
            <li>
                <span class="donut-swatch" style="background: <?= e($donutColors[$row['code']] ?? '#64748b') ?>"></span>
                <span class="blood-chip"><?= e($row['code']) ?></span>
                <strong><?= (int) $row['units_available'] ?></strong>
            </li>
        <?php endforeach; ?>
    </ul>
</div>