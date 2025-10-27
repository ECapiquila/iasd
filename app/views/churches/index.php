<div class="container">
    <h1 class="h4 mb-4">Directório de Igrejas</h1>
    <?php foreach ($districts as $district): ?>
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <?= htmlspecialchars($district['name']); ?>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($district['churches'] as $church): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($church['name']); ?></span>
                        <span class="text-muted small"><?= htmlspecialchars($church['address']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>
