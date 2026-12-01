<?php
/** @var \DonorNexa\Core\Pagination $pager */
if ($pager->pages > 1):
?>
<nav class="pager" aria-label="Pages">
    <?php if ($pager->page > 1): ?>
        <a class="btn btn-outline btn-sm" href="<?= e($pager->link($pager->page - 1)) ?>">&larr; Previous</a>
    <?php endif; ?>
    <span class="muted small">Page <?= (int) $pager->page ?> of <?= (int) $pager->pages ?> (<?= (int) $pager->total ?> records)</span>
    <?php if ($pager->page < $pager->pages): ?>
        <a class="btn btn-outline btn-sm" href="<?= e($pager->link($pager->page + 1)) ?>">Next &rarr;</a>
    <?php endif; ?>
</nav>
<?php endif; ?>
