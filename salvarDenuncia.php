<?php
include("conexao_banco.php");
include("auth.php");

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$titulo = trim($_POST["titulo"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$tipo = $_POST["tipo"] ?? "";
$endereco = trim($_POST["endereco"] ?? "");
$pontoReferencia = trim($_POST["ponto_referencia"] ?? "");
$bairro = trim($_POST["bairro"] ?? "");
$zona = trim($_POST["zona"] ?? "");
$cep = trim($_POST["cep"] ?? "");
$cidade = "Botucatu";
$estado = "SP";
$idUsuario = $_SESSION["id_usuario"] ?? null;
$bairrosBotucatu = require __DIR__ . "/bairros_botucatu.php";

if ($titulo === "" || $descricao === "" || $tipo === "" || $endereco === "" || $bairro === "" || $zona === "") {
    echo "Erro: preencha todos os campos obrigatórios.";
    exit;
}

if (!ctype_digit((string) $tipo)) {
    echo "Erro: tipo de problema inválido.";
    exit;
}

$zonasPermitidas = ["Norte", "Sul", "Leste", "Oeste", "Centro", "Rural"];

if (!in_array($zona, $zonasPermitidas, true)) {
    echo "Erro: zona inválida.";
    exit;
}

if (!in_array($bairro, $bairrosBotucatu, true)) {
    echo "Erro: bairro invalido.";
    exit;
}

$tipo = (int) $tipo;

$fotos = $_FILES["fotos"] ?? null;
$fotosValidas = [];
$tiposPermitidos = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp",
    "image/gif" => "gif"
];
$tamanhoMaximo = 5 * 1024 * 1024;

if ($fotos && isset($fotos["name"]) && is_array($fotos["name"])) {
    for ($i = 0; $i < count($fotos["name"]); $i++) {
        if ($fotos["error"][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        if ($fotos["error"][$i] !== UPLOAD_ERR_OK) {
            echo "Erro ao enviar uma das imagens.";
            exit;
        }

        if ($fotos["size"][$i] > $tamanhoMaximo) {
            echo "Erro: cada imagem deve ter no máximo 5MB.";
            exit;
        }

        $tipoArquivo = mime_content_type($fotos["tmp_name"][$i]);

        if (!isset($tiposPermitidos[$tipoArquivo])) {
            echo "Erro: envie apenas imagens JPG, PNG, WEBP ou GIF.";
            exit;
        }

        $fotosValidas[] = [
            "tmp_name" => $fotos["tmp_name"][$i],
            "tipo" => $tipoArquivo,
            "extensao" => $tiposPermitidos[$tipoArquivo],
            "tamanho" => $fotos["size"][$i]
        ];
    }
}

definirUsuarioLogadoNoBanco($conn);

if ($idUsuario === null) {
    $stmt = $conn->prepare("INSERT INTO denuncias (titulo, descricao, id_tipo, status) VALUES (?, ?, ?, 'enviada')");
    $stmt->bind_param("ssi", $titulo, $descricao, $tipo);
} else {
    $stmt = $conn->prepare("INSERT INTO denuncias (titulo, descricao, id_usuario, id_tipo, status) VALUES (?, ?, ?, ?, 'enviada')");
    $stmt->bind_param("ssii", $titulo, $descricao, $idUsuario, $tipo);
}

if ($stmt->execute()) {
    $idDenuncia = $conn->insert_id;

    $stmtLocalizacao = $conn->prepare("
        INSERT INTO localizacoes
        (id_denuncia, endereco, ponto_referencia, bairro, zona, cidade, estado, cep)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmtLocalizacao->bind_param(
        "isssssss",
        $idDenuncia,
        $endereco,
        $pontoReferencia,
        $bairro,
        $zona,
        $cidade,
        $estado,
        $cep
    );

    $stmtLocalizacao->execute();

    if (count($fotosValidas) > 0) {
        $pastaUpload = __DIR__ . "/uploads/denuncias";

        if (!is_dir($pastaUpload)) {
            mkdir($pastaUpload, 0777, true);
        }

        foreach ($fotosValidas as $foto) {
            $nomeArquivo = "denuncia_" . $idDenuncia . "_" . uniqid() . "." . $foto["extensao"];
            $caminhoFisico = $pastaUpload . "/" . $nomeArquivo;
            $caminhoBanco = "uploads/denuncias/" . $nomeArquivo;

            if (move_uploaded_file($foto["tmp_name"], $caminhoFisico)) {
                $stmtFoto = $conn->prepare("
                    INSERT INTO fotos_denuncia
                    (id_denuncia, caminho_imagem, tipo_arquivo, tamanho_arquivo)
                    VALUES (?, ?, ?, ?)
                ");

                $stmtFoto->bind_param(
                    "issi",
                    $idDenuncia,
                    $caminhoBanco,
                    $foto["tipo"],
                    $foto["tamanho"]
                );

                $stmtFoto->execute();
            }
        }
    }

    echo '
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title>Sucesso</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>

    <body style="background:#f2fbf5;">

        <div class="container d-flex justify-content-center align-items-center vh-100">
            <div class="card shadow p-5 text-center">

                <h2 class="text-success mb-3">Denúncia enviada!</h2>

                <p class="text-muted mb-4">
                    Obrigado por contribuir com o meio ambiente.
                </p>

                <div class="d-flex gap-3 justify-content-center">
                    <a href="index.php" class="btn btn-success">
                        Voltar ao Início
                    </a>

                    <a href="verDenuncias.php" class="btn btn-outline-success">
                        Ver Denúncias
                    </a>
                </div>

            </div>
        </div>

    </body>
    </html>
    ';
    exit;
}

echo "Erro SQL: " . $conn->error;
