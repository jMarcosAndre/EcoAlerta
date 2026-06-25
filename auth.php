<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function usuarioLogado(): bool
{
    return isset($_SESSION["id_usuario"]);
}

function exigirLogin(): void
{
    if (!usuarioLogado()) {
        header("Location: Login.php");
        exit;
    }
}

function exigirAdministrador(): void
{
    exigirLogin();

    if ($_SESSION["tipo_usuario"] !== "administrador") {
        header("Location: index.php");
        exit;
    }
}

function definirUsuarioLogadoNoBanco(mysqli $conn): void
{
    if (isset($_SESSION["id_usuario"])) {
        $conn->query("SET @usuario_logado = " . (int) $_SESSION["id_usuario"]);
        return;
    }

    $conn->query("SET @usuario_logado = NULL");
}