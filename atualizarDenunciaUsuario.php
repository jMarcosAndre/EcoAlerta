<?php
include("conexao_banco.php");
include("auth.php");

exigirLogin();

if ($_SESSION["tipo_usuario"] === "administrador") {
    http_response_code(403);
    echo "Administrador não edita denúncia de usuário.";
    exit;
}

$idUsuario = (int) $_SESSION["id_usuario"];
$idDenuncia = (int) ($_POST["id_denuncia"] ?? 0);

$titulo = trim($_POST["titulo"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$endereco = trim($_POST["endereco"] ?? "");
$pontoReferencia = trim($_POST["ponto_referencia"] ?? "");
$bairro = trim($_POST["bairro"] ?? "");
$zona = trim($_POST["zona"] ?? "");

// Validação dos campos obrigatórios (sem travar uma lista fixa de zonas)
if (
    $idDenuncia <= 0 ||
    $titulo === "" ||
    $descricao === "" ||
    $endereco === "" ||
    $bairro === "" ||
    $zona === ""
) {
    http_response_code(400);
    echo "Dados inválidos. Preencha todos os campos obrigatórios.";
    exit;
}

// Verifica se a denúncia pertence ao usuário logado e está ativa
$consulta = $conn->prepare("
    SELECT id_denuncia
    FROM denuncias
    WHERE id_denuncia = ?
    AND id_usuario = ?
    AND ativo = TRUE
");

$consulta->bind_param("ii", $idDenuncia, $idUsuario);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows !== 1) {
    http_response_code(403);
    echo "Você só pode editar suas próprias denúncias.";
    exit;
}

// Ativa a variável de sessão no MySQL para o Trigger de LOG funcionar perfeitamente
definirUsuarioLogadoNoBanco($conn);

// Iniciamos uma transação para garantir segurança total: ou atualiza os dois blocos ou nenhum
$conn->begin_transaction();

try {
    // 1. Atualiza os dados principais da denúncia
    $stmtDenuncia = $conn->prepare("
        UPDATE denuncias
        SET titulo = ?,
            descricao = ?,
            data_atualizacao = NOW()
        WHERE id_denuncia = ?
        AND id_usuario = ?
    ");
    $stmtDenuncia->bind_param("ssii", $titulo, $descricao, $idDenuncia, $idUsuario);
    $stmtDenuncia->execute();

    // 2. Atualiza os dados correspondentes na tabela de localizações
    $stmtLocalizacao = $conn->prepare("
        UPDATE localizacoes
        SET endereco = ?,
            ponto_referencia = ?,
            bairro = ?,
            zona = ?
        WHERE id_denuncia = ?
    ");
    $stmtLocalizacao->bind_param("ssssi", $endereco, $pontoReferencia, $bairro, $zona, $idDenuncia);
    $stmtLocalizacao->execute();

    // Se as duas tabelas atualizaram sem erros, confirma definitivamente no banco
    $conn->commit();
    
    echo "OK";

} catch (Exception $e) {
    // Caso aconteça qualquer erro inesperado, desfaz tudo (Rollback) para não corromper os dados
    $conn->rollback();
    http_response_code(500);
    echo "Erro ao atualizar os dados no sistema.";
}
?>