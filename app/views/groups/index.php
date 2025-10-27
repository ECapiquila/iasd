<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Grupos e Clubes</h1>
        <a class="btn btn-outline-primary" href="#">Criar novo grupo</a>
    </div>
    <div class="row">
        <?php foreach ($groups as $group): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($group['name']); ?></h5>
                        <p class="text-muted">Tipo: <?= htmlspecialchars($group['type']); ?></p>
                        <p><?= nl2br(htmlspecialchars($group['description'])); ?></p>
                        <a href="#" class="btn btn-sm btn-primary">Entrar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
