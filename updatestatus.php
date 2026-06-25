<?php
include("conexao_banco.php");
include("auth.php");

exigirAdministrador();

$id = (int) ($_GET["id"] ?? 0);
$status = $_GET["status"] ?? "";
$statusPermitidos = ["enviada", "em analise", "resolvida", "cancelada"];
$atualizadoPor = $_SESSION["id_usuario"] ?? null;

if ($id <= 0 || !in_array($status, $statusPermitidos, true)) {
    http_response_code(400);
    echo "Dados inválidos";
    exit;
}

$consulta = $conn->prepare("SELECT status FROM denuncias WHERE id_denuncia = ?");
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows !== 1) {
    http_response_code(404);
    echo "Denúncia não encontrada";
    exit;
}

definirUsuarioLogadoNoBanco($conn);

$stmt = $conn->prepare("UPDATE denuncias SET status = ?, data_atualizacao = NOW(), atualizado_por = ? WHERE id_denuncia = ?");
$stmt->bind_param("sii", $status, $atualizadoPor, $id);
$stmt->execute();

echo "OK";
?>