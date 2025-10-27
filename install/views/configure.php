<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <title>Configurar base de dados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-3">Configurar ligação MySQL</h1>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">Erro: <?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" action="index.php?step=run">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Host</label>
                        <input type="text" class="form-control" name="db_host" value="localhost" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Porta</label>
                        <input type="number" class="form-control" name="db_port" value="3306" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Base de dados</label>
                        <input type="text" class="form-control" name="db_database" value="iasd" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Utilizador</label>
                        <input type="text" class="form-control" name="db_username" value="root" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Senha</label>
                        <input type="password" class="form-control" name="db_password">
                    </div>
                </div>
                <button class="btn btn-primary mt-4">Instalar</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
