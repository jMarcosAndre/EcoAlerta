<?php
include_once("auth.php");
?>

<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm px-4 py-3 eco-navbar">
    <a class="navbar-brand d-flex align-items-center fw-bold eco-brand" href="index.php">
        <div class="logo-icon me-2"><img src="Imagens/plantinha.png"></div>
        EcoAlerta
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="ms-auto d-flex align-items-center gap-4">
            <a href="index.php" class="text-decoration-none text-muted fw-bold eco-nav-link">Início</a>

            <?php if (!usuarioLogado() || $_SESSION["tipo_usuario"] !== "administrador"): ?>
                <a href="criarDenuncias.php" class="text-decoration-none text-muted fw-bold eco-nav-link">Fazer Denúncia</a>
            <?php endif; ?>

            <a href="verDenuncias.php" class="text-decoration-none text-muted fw-bold eco-nav-link">Ver Denúncias</a>

            <?php if (usuarioLogado()): ?>
                <div class="dropdown">
                    <button class="btn btn-success dropdown-toggle fw-bold eco-user-button" type="button" data-bs-toggle="dropdown">
                        <?= htmlspecialchars($_SESSION["nome"]) ?>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                      <?php if ($_SESSION["tipo_usuario"] === "administrador"): ?>
                        <!-- <li>
                            <a class="dropdown-item" href="verDenuncias.php">Área ADM</a>
                        </li> Chapei aqui nao tem pq mas se o pessoal gostar devolve--> 
                        <li>
                            <a class="dropdown-item" href="dashboard.php">Dashboard</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>

                        <li>
                            <a class="dropdown-item text-danger fw-bold" href="logout.php">Sair</a>
                        </li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="Login.php" class="btn btn-success fw-bold px-4 eco-login-button">Entrar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
