<div class="container">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <img src="/assets/img/profile-placeholder.png" class="rounded-circle mb-3" width="120" alt="Perfil">
                    <h4><?= htmlspecialchars($profileUser['name']); ?></h4>
                    <p class="text-muted">Estado: <?= htmlspecialchars($profileUser['ecclesiastical_status'] ?? 'Membro'); ?></p>
                    <?php if ($birthdayToday): ?>
                        <div class="alert alert-success">Hoje é o aniversário deste membro! 🎉</div>
                        <form method="post" action="/profile/<?= $profileUser['id']; ?>/gift" class="mt-3">
                            <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                            <input type="number" name="amount" class="form-control mb-2" placeholder="Valor em Kwanzas">
                            <button class="btn btn-primary w-100">Presentear</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Carteira</div>
                <div class="card-body">
                    <p>Saldo actual: <strong><?= format_kz($wallet['balance'] ?? 0); ?></strong></p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <h3 class="mb-3">Publicações</h3>
            <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <p><?= nl2br(htmlspecialchars($post['body'])); ?></p>
                        <small class="text-muted">Publicado em <?= format_date_pt($post['created_at'], 'dd/MM/yyyy HH:mm'); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
