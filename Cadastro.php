<?php
include("conexao_banco.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="CSSs/cadastro.css">

    <title>Cadastro</title>
</head>

<body>

<div class="d-flex w-100">

    <div class="Tela">

        <div class="conteudo-verde">

            <div class="logo-box">
                <img src="Imagens/plantinha maior.png" class="logo-verde">
            </div> 

            <h1>Proteja o Meio Ambiente</h1>

            <p class="texto-principal">
                Faça parte da mudança. Denuncie crimes ambientais
                e ajude a preservar nossa cidade para as próximas gerações.
            </p>

            <div class="info-box">
                <div class="item-info">
                    <div class="icone-box"><img src="Imagens/check.png"></div>
                    <div>
                        <h3>Denúncias Anônimas</h3>
                        <p> Proteja sua identidade enquanto faz a diferença </p>
                    </div>
                </div>

                <div class="item-info">
                    <div class="icone-box"><img src="Imagens/foguet.png"></div>
                    <div>
                        <h3>Ação Rápida</h3>
                        <p>Denúncias processadas rapidamente</p>
                    </div>
                </div>

                <div class="item-info">
                    <div class="icone-box"><img src="Imagens/grupo.png"></div>
                    <div>
                        <h3>Comunidade Ativa</h3>
                        <p>Junte-se a milhares de cidadãos conscientes</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="Login_campo">
        <a href="index.php" class="btn-voltar-index" aria-label="Voltar para o início" title="Voltar para o início">
            <i class="bi bi-arrow-left-circle"></i>
        </a>

        <div class="container-form">

            <h1>Crie sua conta</h1>

            <p class="subtitulo"> Cadastre-se para ajudar a proteger o meio ambiente</p>

            <form action="cadastrar_usuario.php" method="POST">
                <div class="area_input">
                    <label>Nome</label>
                    <div class="input">
                        <input type="text" name="nome" placeholder="Seu nome" required>
                    </div>
                </div>

                <div class="area_input">
                    <label>Email</label>
                    <div class="input">
                        <input type="email" name="email" placeholder="seu@email.com" required>
                    </div>
                </div>

                <div class="area_input">
                    <label>Senha</label>
                    <div class="input">
                        <input type="password" name="senha" placeholder="********" required>
                    </div>
                </div>

                <div class="area_input">

                    <label>Confirmar Senha</label>

                    <div class="input">
                        <input type="password" name="confirmar_senha" placeholder="********" required>
                    </div>
                </div>

                <button type="submit" class="btn-cadastro">
                    <strong>Cadastrar</strong>
                </button>

                <a href="Login.php" style ="padding-top:30px";>Já possui uma conta?</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
