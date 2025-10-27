<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h1 class="h4 mb-3">Doações</h1>
                    <p>Total arrecadado: <strong><?= format_kz($total); ?></strong></p>
                    <form action="/actions/donations.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="donate">
                        <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                        <div class="mb-3">
                            <label class="form-label">Valor (Kz)</label>
                            <input type="number" step="0.01" class="form-control" name="amount" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mensagem</label>
                            <textarea name="message" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comprovativo (PDF/Imagem)</label>
                            <input type="file" name="receipt" class="form-control">
                        </div>
                        <button class="btn btn-primary">Enviar doação</button>
                    </form>
                </div>
            </div>
            <div class="alert alert-info">
                <strong>Instruções:</strong> Após transferir, anexe o comprovativo para validação pela tesouraria.
            </div>
        </div>
    </div>
</div>
