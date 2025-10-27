<?php
Core\Auth::startSession();
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);
?>
<div class="container">
    <?php foreach ($flash as $type => $messages): ?>
        <?php foreach ((array)$messages as $message): ?>
            <div class="alert alert-<?= htmlspecialchars($type); ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>
</div>
