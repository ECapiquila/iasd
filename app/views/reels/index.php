<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4">Reels</h1>
        <div>
            <span class="badge bg-success">CTR actual: <?= number_format($stats['current'] * 100, 2); ?>%</span>
            <span class="badge bg-secondary">CTR anterior: <?= number_format($stats['previous'] * 100, 2); ?>%</span>
            <?php if ($stats['variation'] !== null): ?>
                <span class="badge bg-info text-dark">Variação: <?= number_format($stats['variation'], 2); ?>%</span>
            <?php endif; ?>
        </div>
    </div>
    <div class="row">
        <?php foreach ($reels as $reel): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <video class="card-img-top" controls>
                        <source src="/uploads/reels/<?= htmlspecialchars($reel['video_path']); ?>" type="video/mp4">
                    </video>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($reel['title']); ?></h5>
                        <p class="text-muted">Vistas: <?= (int)$reel['views']; ?> | Cliques: <?= (int)$reel['clicks']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
