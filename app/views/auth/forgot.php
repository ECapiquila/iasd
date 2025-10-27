<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Recuperar senha</div>
                <div class="card-body">
                    <p>Informe o seu e-mail para receber um link de recuperação.</p>
                    <form action="/actions/auth.php" method="post">
                        <input type="hidden" name="action" value="forgot">
                        <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button class="btn btn-primary">Enviar instruções</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
