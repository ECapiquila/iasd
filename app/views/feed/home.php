<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="h3 mb-4">Bem-vindo à Rede Social Adventista</h1>
            <?php foreach ($posts as $post): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($post['name']); ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($post['body'])); ?></p>
                        <small class="text-muted">Publicado em <?= format_date_pt($post['created_at'], 'dd/MM/yyyy HH:mm'); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="col-lg-4">
            <div class="mb-3 p-3 bg-white shadow-sm rounded">
                <h5 class="mb-3">Doações em Destaque</h5>
                <p>Contribua para os projectos missionários com um clique.</p>
                <a class="btn btn-outline-primary" href="/donations">Quero doar</a>
            </div>
            <?php foreach ($ads as $ad): ?>
                <div class="mb-3 p-3 bg-white rounded shadow-sm">
                    <img src="/uploads/posts/<?= htmlspecialchars($ad['media_path']); ?>" class="img-fluid mb-2" alt="Anúncio">
                    <?php if (!empty($ad['url'])): ?>
                        <a href="<?= htmlspecialchars($ad['url']); ?>" target="_blank" class="stretched-link">Visitar</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
