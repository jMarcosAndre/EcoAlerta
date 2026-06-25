<?php
include("conexao_banco.php");
include("auth.php");

exigirAdministrador();

$autoload = __DIR__ . "/vendor/autoload.php";

if (!file_exists($autoload)) {
    die("Biblioteca HTML2PDF não encontrada. Execute: composer require spipu/html2pdf:5.2.8 --ignore-platform-req=ext-gd");
}

require $autoload;

use Spipu\Html2Pdf\Html2Pdf;

$tipo = $_GET["tipo"] ?? "geral";

function nomeStatusRelatorio(string $status): string
{
    $nomes = [
        "enviada" => "Enviada",
        "em analise" => "Em análise",
        "resolvida" => "Resolvida",
        "cancelada" => "Cancelada"
    ];

    return $nomes[$status] ?? $status;
}

function nomeOperacaoRelatorio(string $operacao): string
{
    $nomes = [
        "INSERT" => "Cadastro",
        "UPDATE" => "Atualização",
        "DELETE" => "Exclusão"
    ];

    return $nomes[$operacao] ?? $operacao;
}

function linhas(mysqli $conn, string $sql): array
{
    $resultado = $conn->query($sql);
    $dados = [];

    while ($linha = $resultado->fetch_assoc()) {
        $dados[] = $linha;
    }

    return $dados;
}

$titulo = "Relatório Geral de Denúncias";
$colunas = ["Título", "Tipo", "Status", "Bairro", "Zona", "Data"];

$dados = linhas($conn, "
    SELECT
        d.titulo,
        COALESCE(t.nome_tipo, 'Sem tipo') AS tipo,
        d.status,
        COALESCE(l.bairro, 'Não informado') AS bairro,
        COALESCE(l.zona, 'Não informada') AS zona,
        DATE_FORMAT(d.data_denuncia, '%d/%m/%Y %H:%i') AS data_denuncia
    FROM denuncias d
    LEFT JOIN tipos_problema t ON d.id_tipo = t.id_tipo
    LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
    WHERE d.ativo = TRUE
    ORDER BY d.data_denuncia DESC
");

if ($tipo === "status") {
    $titulo = "Relatório de Denúncias por Status";
    $colunas = ["Status", "Total"];

    $dados = linhas($conn, "
        SELECT status, COUNT(*) AS total
        FROM denuncias
        WHERE ativo = TRUE
        GROUP BY status
        ORDER BY total DESC
    ");
}

if ($tipo === "tipos") {
    $titulo = "Relatório de Denúncias por Tipo";
    $colunas = ["Tipo de Problema", "Total"];

    $dados = linhas($conn, "
        SELECT COALESCE(t.nome_tipo, 'Sem tipo') AS tipo, COUNT(d.id_denuncia) AS total
        FROM denuncias d
        LEFT JOIN tipos_problema t ON d.id_tipo = t.id_tipo
        WHERE d.ativo = TRUE
        GROUP BY t.nome_tipo
        ORDER BY total DESC
    ");
}

if ($tipo === "zonas") {
    $titulo = "Relatório de Denúncias por Zona";
    $colunas = ["Zona", "Total"];

    $dados = linhas($conn, "
        SELECT COALESCE(l.zona, 'Não informada') AS zona, COUNT(d.id_denuncia) AS total
        FROM denuncias d
        LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
        WHERE d.ativo = TRUE
        GROUP BY l.zona
        ORDER BY total DESC
    ");
}

if ($tipo === "bairros") {
    $titulo = "Relatório de Denúncias por Bairro";
    $colunas = ["Bairro", "Zona", "Total"];

    $dados = linhas($conn, "
        SELECT
            COALESCE(l.bairro, 'Não informado') AS bairro,
            COALESCE(l.zona, 'Não informada') AS zona,
            COUNT(d.id_denuncia) AS total
        FROM denuncias d
        LEFT JOIN localizacoes l ON d.id_denuncia = l.id_denuncia
        WHERE d.ativo = TRUE
        GROUP BY l.bairro, l.zona
        ORDER BY total DESC
    ");
}

if ($tipo === "logs") {
    $titulo = "Relatório de Logs do Sistema";
    $colunas = ["Tabela", "Operação", "Registro", "Usuário", "Data"];

    $dados = linhas($conn, "
        SELECT
            l.tabela,
            l.operacao,
            l.id_registro,
            COALESCE(u.nome, 'Sistema/sem login') AS usuario,
            DATE_FORMAT(l.data_operacao, '%d/%m/%Y %H:%i') AS data_operacao
        FROM logs_sistema l
        LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
        ORDER BY l.data_operacao DESC
        LIMIT 200
    ");
}

ob_start();
?>

<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
        color: #222;
    }

    h1 {
        color: #0a7d34;
        text-align: center;
        font-size: 20px;
        margin-bottom: 6px;
    }

    .subtitulo {
        text-align: center;
        color: #666;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #0a7d34;
        color: white;
        padding: 8px;
        border: 1px solid #0a7d34;
    }

    td {
        padding: 7px;
        border: 1px solid #ccc;
    }

    tr:nth-child(even) td {
        background: #f2fbf5;
    }
</style>

<page backtop="10mm" backbottom="10mm" backleft="10mm" backright="10mm">
    <h1><?= htmlspecialchars($titulo) ?></h1>

    <div class="subtitulo">
        EcoAlerta - Botucatu/SP - Gerado em <?= date("d/m/Y H:i") ?>
    </div>

    <table>
        <thead>
            <tr>
                <?php foreach ($colunas as $coluna): ?>
                    <th><?= htmlspecialchars($coluna) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (count($dados) === 0): ?>
                <tr>
                    <td colspan="<?= count($colunas) ?>">Nenhum dado encontrado.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($dados as $linha): ?>
                <tr>
                    <?php if ($tipo === "geral"): ?>
                        <td><?= htmlspecialchars($linha["titulo"]) ?></td>
                        <td><?= htmlspecialchars($linha["tipo"]) ?></td>
                        <td><?= htmlspecialchars(nomeStatusRelatorio($linha["status"])) ?></td>
                        <td><?= htmlspecialchars($linha["bairro"]) ?></td>
                        <td><?= htmlspecialchars($linha["zona"]) ?></td>
                        <td><?= htmlspecialchars($linha["data_denuncia"]) ?></td>

                    <?php elseif ($tipo === "status"): ?>
                        <td><?= htmlspecialchars(nomeStatusRelatorio($linha["status"])) ?></td>
                        <td><?= (int) $linha["total"] ?></td>

                    <?php elseif ($tipo === "tipos"): ?>
                        <td><?= htmlspecialchars($linha["tipo"]) ?></td>
                        <td><?= (int) $linha["total"] ?></td>

                    <?php elseif ($tipo === "zonas"): ?>
                        <td><?= htmlspecialchars($linha["zona"]) ?></td>
                        <td><?= (int) $linha["total"] ?></td>

                    <?php elseif ($tipo === "bairros"): ?>
                        <td><?= htmlspecialchars($linha["bairro"]) ?></td>
                        <td><?= htmlspecialchars($linha["zona"]) ?></td>
                        <td><?= (int) $linha["total"] ?></td>

                    <?php elseif ($tipo === "logs"): ?>
                        <td><?= htmlspecialchars($linha["tabela"]) ?></td>
                        <td><?= htmlspecialchars(nomeOperacaoRelatorio($linha["operacao"])) ?></td>
                        <td><?= (int) $linha["id_registro"] ?></td>
                        <td><?= htmlspecialchars($linha["usuario"]) ?></td>
                        <td><?= htmlspecialchars($linha["data_operacao"]) ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</page>

<?php
$html = ob_get_clean();

$html2pdf = new Html2Pdf("P", "A4", "pt");
$html2pdf->writeHTML($html);
$html2pdf->output("relatorio_" . $tipo . ".pdf");
?>