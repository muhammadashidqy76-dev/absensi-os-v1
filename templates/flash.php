<?php
$flash = flash();
if ($flash !== null):
?>
<div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
</div>
<?php endif; ?>
