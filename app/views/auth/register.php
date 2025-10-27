<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Criar conta</div>
                <div class="card-body">
                    <form action="/actions/auth.php" method="post">
                        <input type="hidden" name="action" value="register">
                        <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                        <div class="mb-3">
                            <label class="form-label">Nome completo</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Senha</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar senha</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Criar conta</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
