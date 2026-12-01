<?php
/** @var array $matrix  group => ['donates_to' => [...], 'receives_from' => [...]] */
?>
<section class="section">
    <div class="container">
    <div class="section-head">
        <h1>Blood Group Compatibility</h1>
        <p class="muted">ABO and Rh compatibility used by the matching engine. Source: the blood_compatibility table.</p>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <caption class="sr-only">Blood group compatibility</caption>
            <thead>
                <tr>
                    <th scope="col">Blood group</th>
                    <th scope="col">Can donate to</th>
                    <th scope="col">Can receive from</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($matrix as $group => $info): ?>
                    <tr>
                        <th scope="row"><span class="blood-chip"><?= e($group) ?></span></th>
                        <td><?= e(implode(', ', $info['donates_to'])) ?: '-' ?></td>
                        <td><?= e(implode(', ', $info['receives_from'])) ?: '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
</section>
