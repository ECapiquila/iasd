<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Auditoria</h1>
        <a class="btn btn-outline-secondary" href="/actions/admin.php?action=export_audit">Exportar CSV</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Data</th>
                <th>Utilizador</th>
                <th>Ação</th>
                <th>Entidade</th>
                <th>Detalhes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= format_date_pt($log['created_at'], 'dd/MM/yyyy HH:mm'); ?></td>
                    <td><?= htmlspecialchars($log['name']); ?></td>
                    <td><?= htmlspecialchars($log['action']); ?></td>
                    <td><?= htmlspecialchars($log['entity']); ?> #<?= (int)$log['entity_id']; ?></td>
                    <td><small><?= htmlspecialchars($log['meta']); ?></small></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
