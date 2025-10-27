<div class="container">
    <h1 class="h4 mb-4">Resultados da pesquisa por "<?= htmlspecialchars($query); ?>"</h1>
    <div class="row">
        <div class="col-md-4">
            <h5>Pessoas</h5>
            <ul class="list-group mb-4">
                <?php foreach ($users as $user): ?>
                    <li class="list-group-item">
                        <a href="/profile/<?= $user['id']; ?>"><?= htmlspecialchars($user['name']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h5>Igrejas</h5>
            <ul class="list-group mb-4">
                <?php foreach ($churches as $church): ?>
                    <li class="list-group-item">
                        <?= htmlspecialchars($church['name']); ?> <br>
                        <small class="text-muted">Distrito: <?= htmlspecialchars($church['district_name']); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="col-md-4">
            <h5>Grupos</h5>
            <ul class="list-group mb-4">
                <?php foreach ($groups as $group): ?>
                    <li class="list-group-item"><?= htmlspecialchars($group['name']); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
