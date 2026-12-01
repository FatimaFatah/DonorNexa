<?php
/**
 * Header of the ranked-donors page: request summary and close/cancel actions.
 * Re-rendered after fulfil or cancel, without a page reload.
 *
 * @var array $request   Request row (HospitalRepository/RequestRepository::find shape)
 * @var int   $remaining Units still needed
 */
$open = $request['status'] === 'open';
?>
<div class="request-header" id="request-header">
    <div class="page-head">
        <div>
            <h1>Request #<?= (int) $request['id'] ?>: <span class="blood-chip"><?= e($request['blood_group']) ?></span></h1>
            <p class="muted">
                <span class="pill pill-<?= e($request['urgency']) ?>"><?= e(label($request['urgency'])) ?></span>
                Needs <?= (int) $request['units_needed'] ?> unit(s), <?= (int) $request['units_fulfilled'] ?> fulfilled,
                <strong><?= (int) $remaining ?> remaining</strong>.
                Required by <?= e(fmtDateTime($request['required_by'])) ?>.
            </p>
        </div>
        <span class="<?= tagClass($request['status']) ?> tag-lg"><?= e(label($request['status'])) ?></span>
    </div>

    <?php if ($open): ?>
        <div class="row-actions">
            <form method="post" action="<?= e(url('hospital/request/close')) ?>" class="inline-form" data-ajax>
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                <input type="hidden" name="context" value="ranked">
                <button class="btn btn-success" name="action" value="fulfilled" type="submit">Mark as fulfilled</button>
            </form>
            <form method="post" action="<?= e(url('hospital/request/close')) ?>" class="inline-form" data-ajax
                  data-confirm="Cancel this request? Your trust score will be reduced.">
                <?= \DonorNexa\Core\Csrf::field() ?>
                <input type="hidden" name="request_id" value="<?= (int) $request['id'] ?>">
                <input type="hidden" name="context" value="ranked">
                <button class="btn btn-danger" name="action" value="cancelled" type="submit">Cancel request</button>
            </form>
        </div>
    <?php endif; ?>
</div>
