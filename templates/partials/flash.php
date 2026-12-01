<?php
use DonorNexa\Core\Session;

$flashSuccess = Session::getFlash('success');
$flashError   = Session::getFlash('error');
?>
<?php if ($flashSuccess): ?>
    <div class="alert alert-success" role="status"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError): ?>
    <div class="alert alert-error" role="alert"><?= e($flashError) ?></div>
<?php endif; ?>
