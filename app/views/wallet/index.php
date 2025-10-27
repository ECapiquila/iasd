<div class="container">
    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5>Saldo disponível</h5>
                    <p class="display-6"><?= format_kz($wallet['balance']); ?></p>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalSaque">Solicitar saque</button>
                </div>
            </div>
            <div class="card">
                <div class="card-header">Pedidos de Saque</div>
                <div class="card-body">
                    <?php foreach ($payouts as $payout): ?>
                        <div class="mb-2">
                            <strong><?= format_kz($payout['amount']); ?></strong>
                            <span class="badge bg-secondary"><?= htmlspecialchars($payout['status']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <h4>Extrato</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction): $meta = json_decode($transaction['meta'], true); ?>
                        <tr>
                            <td><?= format_date_pt($transaction['created_at'], 'dd/MM/yyyy HH:mm'); ?></td>
                            <td><?= htmlspecialchars($transaction['type']); ?></td>
                            <td><?= format_kz($transaction['amount']); ?></td>
                            <td><small><?= htmlspecialchars(json_encode($meta)); ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSaque" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/actions/wallet.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Solicitar Saque</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="payout_request">
                    <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label">Valor (Kz)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dados bancários</label>
                        <textarea name="bank_data" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary">Enviar pedido</button>
                </div>
            </form>
        </div>
    </div>
</div>
