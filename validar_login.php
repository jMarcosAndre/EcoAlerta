<?php
include("conexao_banco.php");

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($email === "" || $senha === "") {
    echo "<script>alert('Preencha email e senha.'); window.location.href='Login.php';</script>";
    exit;
}

$stmt = $conn->prepare("SELECT id_usuario, nome, email, senha, tipo_usuario, ativo FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {
    echo "<script>alert('Email ou senha inválidos.'); window.location.href='Login.php';</script>";
    exit;
}

$usuario = $resultado->fetch_assoc();

if (!$usuario["ativo"]) {
    echo "<script>alert('Usuário inativo.'); window.location.href='Login.php';</script>";
    exit;
}

$senhaCorreta = password_verify($senha, $usuario["senha"]);

if (!$senhaCorreta && hash_equals($usuario["senha"], $senha)) {
    $senhaCorreta = true;
    $novoHash = password_hash($senha, PASSWORD_DEFAULT);

    $conn->query("SET @usuario_logado = " . (int) $usuario["id_usuario"]);

    $atualizarSenha = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id_usuario = ?");
    $atualizarSenha->bind_param("si", $novoHash, $usuario["id_usuario"]);
    $atualizarSenha->execute();
}

if (!$senhaCorreta) {
    echo "<script>alert('Email ou senha inválidos.'); window.location.href='Login.php';</script>";
    exit;
}

$_SESSION["id_usuario"] = $usuario["id_usuario"];
$_SESSION["nome"] = $usuario["nome"];
$_SESSION["email"] = $usuario["email"];
$_SESSION["tipo_usuario"] = $usuario["tipo_usuario"];

if ($usuario["tipo_usuario"] === "administrador") {
    header("Location: verDenuncias.php");
    exit;
}

header("Location: index.php");
exit;