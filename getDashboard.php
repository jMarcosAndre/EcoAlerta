<?php
include("conexao_banco.php");
include("auth.php");

exigirAdministrador();

function buscarLinhas(mysqli $conn, string $sql): array
{
    $resultado = $conn->query($sql);
    $dados = [];

    while ($linha = $resultado->fetch_assoc()) {
        $dados[] = $linha;
    }

    return $dados;
}

$cards = [
    "total" => 0,
    "enviadas" => 0,
    "em_analise" => 0,
    "resolvidas" => 0,
    "canceladas" => 0
];

$resultadoCards = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'enviada' THEN 1 ELSE 0 END) AS enviadas,
        SUM(CASE WHEN status = 'em analise' THEN 1 ELSE 0 END) AS em_analise,
        SUM(CASE WHEN status = 'resolvida' THEN 1 ELSE 0 END) AS resolvidas,
        SUM(CASE WHEN status = 'cancelada' THEN 1 ELSE 0 END) AS canceladas
    FROM denuncias
    WHERE ativo = TRUE
");

if ($resultadoCards && $linha = $resultadoCards->fetch_assoc()) {
    $cards = [
        "total" => (int) $linha["total"],
        "enviadas" => (int) $linha["enviadas"],
        "em_analise" => (int) $linha["em_analise"],
        "resolvidas" => (int) $linha["resolvidas"],
        "canceladas" => (int) $linha["canceladas"]
    ];
}

$status = buscarLinhas($conn, "
    SELECT status AS nome, COUNT(*) AS total
    FROM denuncias
    WHERE ativo = TRUE
    GROUP BY status
    ORDER BY total DESC
");

$tipos = buscarLinhas($conn, "
    SELECT COALESCE(t.nome_tipo, 'Sem tipo') AS nome, COUNT(d.id_denuncia) AS total
    FROM denuncias d
    LEFT JOIN tipos_problema t ON d.id_tipo = t.id_tipo
    WHERE d.ativo = TRUE
    GROUP BY t.nome_tipo
    ORDER BY total DESC
");

$zonas = buscarLinhas($conn, "
    SELECT COALESCE(l.zona, 'Não informada') AS nome, COUNT(d.id_denuncia) AS total
    FROM denuncias d
    LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
    WHERE d.ativo = TRUE
    GROUP BY l.zona
    ORDER BY total DESC
");

$bairros = buscarLinhas($conn, "
    SELECT COALESCE(l.bairro, 'Não informado') AS nome, COUNT(d.id_denuncia) AS total
    FROM denuncias d
    LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
    WHERE d.ativo = TRUE
    GROUP BY l.bairro
    ORDER BY total DESC
    LIMIT 10
");

$meses = buscarLinhas($conn, "
    SELECT
        DATE_FORMAT(MIN(data_denuncia), '%m/%Y') AS nome,
        COUNT(*) AS total
    FROM denuncias
    WHERE ativo = TRUE
    GROUP BY YEAR(data_denuncia), MONTH(data_denuncia)
    ORDER BY YEAR(data_denuncia), MONTH(data_denuncia)
");

header("Content-Type: application/json; charset=utf-8");

echo json_encode([
    "cards" => $cards,
    "status" => $status,
    "tipos" => $tipos,
    "zonas" => $zonas,
    "bairros" => $bairros,
    "meses" => $meses
]);
?>