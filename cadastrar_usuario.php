<?php
include("conexao_banco.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Cadastro.php");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$confirmarSenha = $_POST["confirmar_senha"] ?? "";

if ($nome === "" || $email === "" || $senha === "" || $confirmarSenha === "") {
    echo "<script>alert('Preencha todos os campos.'); window.location.href='Cadastro.php';</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Informe um email válido.'); window.location.href='Cadastro.php';</script>";
    exit;
}

if ($senha !== $confirmarSenha) {
    echo "<script>alert('As senhas não coincidem.'); window.location.href='Cadastro.php';</script>";
    exit;
}

$verificar = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
$verificar->bind_param("s", $email);
$verificar->execute();
$resultado = $verificar->get_result();

if ($resultado->num_rows > 0) {
    echo "<script>alert('Esse email já está cadastrado.'); window.location.href='Cadastro.php';</script>";
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
$tipoUsuario = "cidadao";

$conn->query("SET @usuario_logado = NULL");

$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nome, $email, $senhaHash, $tipoUsuario);

if ($stmt->execute()) {
    echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='Login.php';</script>";
    exit;
}

echo "<script>alert('Erro ao cadastrar usuário.'); window.location.href='Cadastro.php';</script>";
?>