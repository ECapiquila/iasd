<?php use Core\Auth; ?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Rede Social Adventista</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (Auth::check()): ?>
                    <li class="nav-item"><a class="nav-link" href="/feed">Feed</a></li>
                    <li class="nav-item"><a class="nav-link" href="/stories">Stories</a></li>
                    <li class="nav-item"><a class="nav-link" href="/reels">Reels</a></li>
                    <li class="nav-item"><a class="nav-link" href="/groups">Grupos</a></li>
                    <li class="nav-item"><a class="nav-link" href="/churches">Igrejas</a></li>
                    <li class="nav-item"><a class="nav-link" href="/wallet">Carteira</a></li>
                    <li class="nav-item"><a class="nav-link" href="/letters">Cartas</a></li>
                    <li class="nav-item"><a class="nav-link" href="/search">Pesquisa</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/donations">Doações</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex">
                <?php if (Auth::check()): ?>
                    <form class="d-flex me-3" action="/search" method="get">
                        <input class="form-control" type="search" name="q" placeholder="Pesquisar pessoas, igrejas...">
                    </form>
                    <a class="btn btn-outline-danger me-2" href="/profile/<?= Auth::user()['id']; ?>">Perfil</a>
                    <form action="/actions/auth.php" method="post">
                        <input type="hidden" name="action" value="logout">
                        <input type="hidden" name="<?= htmlspecialchars((require __DIR__ . '/../../config/security.php')['csrf_token_name']); ?>" value="<?= htmlspecialchars(Core\Security::csrfToken()); ?>">
                        <button class="btn btn-outline-secondary">Sair</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-outline-primary me-2" href="/auth/login">Entrar</a>
                    <a class="btn btn-primary" href="/auth/register">Criar conta</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
