<?php
include("conexao_banco.php");
include("auth.php");

exigirLogin();

$tipo = $_GET["tipo"] ?? "";
$status = $_GET["status"] ?? "";
$statusPermitidos = ["enviada", "em analise", "resolvida", "cancelada"];

$usuarioAdmin = $_SESSION["tipo_usuario"] === "administrador";
$idUsuario = (int) $_SESSION["id_usuario"];

$sql = "SELECT
    d.id_denuncia AS id,
    d.id_usuario,
    d.titulo,
    d.descricao,
    d.status,
    t.nome_tipo AS tipo,
    l.endereco,
    l.ponto_referencia,
    l.bairro,
    l.zona,
    l.cidade,
    l.estado,
    l.cep,
    DATE_FORMAT(d.data_denuncia, '%d/%m/%Y %H:%i') AS data,
    GROUP_CONCAT(f.caminho_imagem SEPARATOR '||') AS fotos
FROM denuncias d
LEFT JOIN tipos_problema t ON d.id_tipo = t.id_tipo
LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
LEFT JOIN fotos_denuncia f ON d.id_denuncia = f.id_denuncia
WHERE d.ativo = TRUE";

$params = [];
$types = "";

if (!$usuarioAdmin) {
    $sql .= " AND d.id_usuario = ?";
    $params[] = $idUsuario;
    $types .= "i";
}

if ($tipo !== "" && ctype_digit((string) $tipo)) {
    $sql .= " AND d.id_tipo = ?";
    $params[] = (int) $tipo;
    $types .= "i";
}

if ($status !== "" && in_array($status, $statusPermitidos, true)) {
    $sql .= " AND d.status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " GROUP BY
    d.id_denuncia,
    d.id_usuario,
    d.titulo,
    d.descricao,
    d.status,
    t.nome_tipo,
    l.endereco,
    l.ponto_referencia,
    l.bairro,
    l.zona,
    l.cidade,
    l.estado,
    l.cep,
    d.data_denuncia
ORDER BY d.data_denuncia DESC";

$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$dados = [];

while ($row = $result->fetch_assoc()) {
    $row["fotos"] = $row["fotos"] ? explode("||", $row["fotos"]) : [];
    $dados[] = $row;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($dados);