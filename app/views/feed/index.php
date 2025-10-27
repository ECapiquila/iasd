<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <form action="/actions/posts.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="create_post">
                        <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                        <textarea class="form-control mb-3" name="body" rows="3" placeholder="Partilhe uma mensagem inspiradora..."></textarea>
                        <div class="d-flex justify-content-between">
                            <div>
                                <input type="file" name="media[]" multiple>
                            </div>
                            <button class="btn btn-primary">Publicar</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between">
                        <strong><?= htmlspecialchars($post['name']); ?></strong>
                        <small><?= format_date_pt($post['created_at'], 'dd/MM/yyyy HH:mm'); ?></small>
                    </div>
                    <div class="card-body">
                        <p><?= nl2br(htmlspecialchars($post['body'])); ?></p>
                        <div class="d-flex gap-3">
                            <form method="post" action="/actions/posts.php" class="d-inline">
                                <input type="hidden" name="action" value="react">
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <input type="hidden" name="reaction" value="amen">
                                <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                                <button class="btn btn-sm btn-outline-success">Dizer Amém</button>
                            </form>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#comentarios-<?= $post['id']; ?>">Comentários</button>
                        </div>
                        <div id="comentarios-<?= $post['id']; ?>" class="collapse mt-3">
                            <form method="post" action="/actions/posts.php" class="mb-3">
                                <input type="hidden" name="action" value="comment">
                                <input type="hidden" name="post_id" value="<?= $post['id']; ?>">
                                <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                                <textarea class="form-control" name="body" rows="2" placeholder="Escreva um comentário edificante..."></textarea>
                                <button class="btn btn-sm btn-primary mt-2">Comentar</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="col-lg-4">
            <div class="mb-3 p-3 bg-white rounded shadow-sm">
                <h5>Notificações</h5>
                <ul class="list-group list-group-flush">
                    <?php foreach ($notifications as $notification): ?>
                        <li class="list-group-item">Novo alerta: <?= htmlspecialchars($notification['type']); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="mb-3 p-3 bg-white rounded shadow-sm">
                <h5>Amigos Online</h5>
                <div class="d-flex overflow-auto">
                    <?php foreach ($onlineFriends as $friend): ?>
                        <a href="/profile/<?= $friend['id']; ?>" class="badge bg-success me-2 text-decoration-none"><?= htmlspecialchars($friend['name']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="mb-3 p-3 bg-white rounded shadow-sm">
                <h5>Stories em Destaque</h5>
                <?php foreach ($stories as $story): ?>
                    <div class="mb-2">Story de <?= htmlspecialchars($story['name']); ?></div>
                <?php endforeach; ?>
            </div>
            <div class="mb-3 p-3 bg-white rounded shadow-sm">
                <h5>Reels</h5>
                <?php foreach ($reels as $reel): ?>
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span><?= htmlspecialchars($reel['title']); ?></span>
                        <span class="text-muted small">Vistas: <?= (int)$reel['views']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
