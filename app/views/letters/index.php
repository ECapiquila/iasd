<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">Cartas de Recomendação</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCarta">Solicitar carta</button>
    </div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Igreja Origem</th>
                        <th>Igreja Destino</th>
                        <th>Estado</th>
                        <th>Documento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($letters as $letter): ?>
                        <tr>
                            <td><?= format_date_pt($letter['created_at'], 'dd/MM/yyyy'); ?></td>
                            <td><?= htmlspecialchars($letter['from_church']); ?></td>
                            <td><?= htmlspecialchars($letter['to_church']); ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($letter['status']); ?></span></td>
                            <td>
                                <?php if ($letter['pdf_path']): ?>
                                    <a href="/uploads/letters/<?= htmlspecialchars($letter['pdf_path']); ?>" target="_blank">Abrir</a>
                                <?php else: ?>
                                    <span class="text-muted">Aguardando</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCarta" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/actions/letters.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Nova carta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="request_letter">
                    <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label">Igreja destino</label>
                        <select name="to_church_id" class="form-select" required>
                            <?php foreach ($churches as $church): ?>
                                <option value="<?= $church['id']; ?>"><?= htmlspecialchars($church['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observações</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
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
