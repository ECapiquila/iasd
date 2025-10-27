<div class="container">
    <h1 class="h4 mb-3">Stories</h1>
    <div class="row">
        <?php foreach ($stories as $story): ?>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">
                        <span class="badge bg-primary mb-2"><?= htmlspecialchars($story['name']); ?></span>
                        <p class="mb-2">Expira em <?= format_date_pt($story['expires_at'], 'dd/MM HH:mm'); ?></p>
                        <?php if ($story['has_audio']): ?>
                            <span class="text-success">Com áudio</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
