<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <title>Requisitos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-3">Verificação de requisitos</h1>
            <ul class="list-group mb-3">
                <?php foreach ($requirements as $label => $passed): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($label); ?>
                        <span class="badge <?= $passed ? 'bg-success' : 'bg-danger'; ?>"><?= $passed ? 'OK' : 'Falha'; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn-primary" href="index.php?step=configure">Continuar</a>
        </div>
    </div>
</div>
</body>
</html>
