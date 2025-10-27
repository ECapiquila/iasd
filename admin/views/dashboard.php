<div class="container">
    <h1 class="h3 mb-4">Painel Administrativo</h1>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Total de Doações</p>
                    <h4><?= format_kz($widgets['total_donations']); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Saldo em circulação</p>
                    <h4><?= format_kz($widgets['circulating_balance']); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted">Saques pendentes</p>
                    <h4><?= (int)$widgets['pending_payouts']; ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted">CTR Reels (7d)</p>
                    <h4><?= number_format($widgets['reels_ctr']['current'] * 100, 2); ?>%</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-header">Crescimento de utilizadores (últimos 30 dias)</div>
        <div class="card-body">
            <pre><?= json_encode($widgets['user_growth'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); ?></pre>
        </div>
    </div>
</div>
