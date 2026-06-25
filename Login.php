<?php
include("conexao_banco.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="CSSs/login.css">
    <title>Login</title>
</head>
<body>
<div class="d-flex w-100">

    <div class="Tela">
         <img src="Imagens/LOGO.jpeg" class="logo" style=" width: 400px; height:350px;">
    </div>

    <div class="Login_campo">
        <a href="index.php" class="btn-voltar-index" aria-label="Voltar para o início" title="Voltar para o início">
            <i class="bi bi-arrow-left-circle"></i>
        </a>

        <div class="container-form" style="width:100%;">

                <h1>Bem-vindo</h1>
                <p>Entre na sua conta para continuar</p>

                <form action="validar_login.php" method="POST">
                    <div class="area_input">
                        <label>Email</label>
                        <div class="input-icone">
                            <img src="Imagens/icone_email.png" class="icone" style="padding-right: 10px;">
                            <input type="email" name="email" placeholder="seu@email.com" required>
                        </div>
                    </div>

                    <div class="area_input">
                        <label>Senha</label>
                        <div class="input-icone">
                            <img src="Imagens/icone_senha.png" class="icone" style="padding-right: 10px;">
                            <input type="password" name="senha" placeholder="********" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <strong>Entrar</strong>
                    </button>

                    <p style="margin-top: 15px; text-align: center;">OU</p>

                    <button type="button" class="btn-login btn-cadastro" onclick="window.location.href='Cadastro.php';">
                        <strong>Cadastrar</strong>
                    </button>
                </form>

    </div>

</div>
</body>
</html>
