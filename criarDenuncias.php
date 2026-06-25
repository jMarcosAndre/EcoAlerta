<?php
include("conexao_banco.php");
include("auth.php");

exigirLogin();

if ($_SESSION["tipo_usuario"] === "administrador") {
    header("Location: verDenuncias.php");
    exit;
}

$bairrosBotucatu = require __DIR__ . "/bairros_botucatu.php";
$tipos = $conn->query("SELECT * FROM tipos_problema");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Criar Denúncia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSSs/bonito.css">
</head>

<body class="pagina-verde">

    <?php include("navbar.php"); ?>

    <main>
        <div class="container py-5">
            <h2 class="mb-4 text-center fw-bold">Fazer Denúncia</h2>

            <form action="salvarDenuncia.php" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm formulario-denuncia">
                <div class="mb-3">
                    <label class="form-label">Título</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo de Problema</label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Selecione...</option>
                        <?php while ($t = $tipos->fetch_assoc()): ?>
                            <option value="<?= $t['id_tipo'] ?>">
                                <?= htmlspecialchars($t['nome_tipo']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CEP</label>
                        <input type="text" name="cep" id="cep" class="form-control" placeholder="Ex: 18600000" maxlength="9">
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label">Endereço</label>
                        <input type="text" name="endereco" id="endereco" class="form-control" placeholder="Rua, avenida ou local do problema" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ponto de referência</label>
                    <input type="text" name="ponto_referencia" id="ponto_referencia" class="form-control" placeholder="Ex: perto da escola, mercado, praça...">
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Bairro</label>
                        <select name="bairro" id="bairro" class="form-select" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($bairrosBotucatu as $bairroBotucatu): ?>
                                <option value="<?= htmlspecialchars($bairroBotucatu) ?>">
                                    <?= htmlspecialchars($bairroBotucatu) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-5 mb-3">
                        <label class="form-label">Zona</label>
                        <select name="zona" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Norte">Norte</option>
                            <option value="Sul">Sul</option>
                            <option value="Leste">Leste</option>
                            <option value="Oeste">Oeste</option>
                            <option value="Centro">Centro</option>
                            <option value="Rural">Rural</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" name="cidade" value="Botucatu">
                <input type="hidden" name="estado" value="SP">

                <div class="mb-4">
                    <label class="form-label">Fotos da denúncia</label>
                    <input type="file" name="fotos[]" class="form-control" accept="image/png,image/jpeg,image/webp,image/gif" multiple>
                    <small class="text-muted">Você pode enviar mais de uma imagem, evite mostrar rostos.</small>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Enviar Denúncia
                </button>
            </form>
        </div>
    </main>

    <?php include("footer.php"); ?>

    <script src="localizacaoDenuncia.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
