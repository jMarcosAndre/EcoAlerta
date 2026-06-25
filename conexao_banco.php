<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "ecoalerta";

$conn = new mysqli($host, $user, $pass, $db);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (isset($_SESSION['id_usuario'])) {
    $conn->query("SET @usuario_logado = " . (int)$_SESSION['id_usuario']);
} else {
    $conn->query("SET @usuario_logado = NULL");
}


if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");