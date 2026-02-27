<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/index.php">Finance SaaS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="/index.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=income&action=index">Receitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=box&action=index">Caixinhas</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=expense&action=index">Despesas</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=vr&action=index">VR</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=monthlyReport&action=index">Relatórios</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/index.php?controller=auth&action=logout">Sair</a>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=auth&action=login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="/index.php?controller=auth&action=register">Registrar</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

