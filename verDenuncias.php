<?php
include("auth.php");

exigirLogin();

$usuarioAdmin = $_SESSION["tipo_usuario"] === "administrador";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Denúncias</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/font-awesome.min.css"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSSs/bonito.css">
</head>

<body>

    <?php include("navbar.php"); ?>

    <main>
        <div class="container py-5">
            <section class="pagina-denuncias-topo">
                <div>
                    <span class="pagina-etiqueta">Acompanhamento</span>

                    <h1>
                        <?= $usuarioAdmin ? "Denúncias ambientais" : "Minhas denúncias" ?>
                    </h1>

                    <p>
                        <?= $usuarioAdmin
                            ? "Veja todas as denúncias cadastradas e acompanhe o andamento de cada caso."
                            : "Veja e edite as denúncias que você enviou para o EcoAlerta."
                        ?>
                    </p>
                </div>
            </section>

            <section class="filtros-denuncias">
                <div class="campo-filtro">
                    <label for="tipo">Tipo de problema</label>
                    <select id="tipo" onchange="carregar()">
                        <option value="">Todos os tipos</option>
                        <option value="1">Queimada</option>
                        <option value="2">Descarte de lixo</option>
                        <option value="3">Poluição sonora</option>
                        <option value="4">Poluição da água</option>
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="status">Status</label>
                    <select id="status" onchange="carregar()">
                        <option value="">Todos</option>
                        <option value="enviada">Enviada</option>
                        <option value="em analise">Em análise</option>
                        <option value="resolvida">Resolvida</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>
            </section>

            <section id="lista" class="lista-denuncias"></section>
        </div>
    </main>

    <div class="modal fade" id="modalDenuncia" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalhes da denúncia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body" id="conteudoModalDenuncia"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditarDenuncia" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="formEditarDenuncia">
                    <div class="modal-header">
                        <h5 class="modal-title">Editar minha denúncia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" name="id_denuncia" id="editar_id_denuncia">

                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="titulo" id="editar_titulo" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descrição / comentário</label>
                            <textarea name="descricao" id="editar_descricao" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Endereço</label>
                            <input type="text" name="endereco" id="editar_endereco" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ponto de referência</label>
                            <input type="text" name="ponto_referencia" id="editar_ponto_referencia" class="form-control">
                        </div>

                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label class="form-label">Bairro</label>
                                <input type="text" name="bairro" id="editar_bairro" class="form-control" required>
                            </div>

                            <div class="col-md-5 mb-3">
                                <label class="form-label">Zona</label>
                                <select name="zona" id="editar_zona" class="form-select" required>
                                    <option value="Norte">Norte</option>
                                    <option value="Sul">Sul</option>
                                    <option value="Leste">Leste</option>
                                    <option value="Oeste">Oeste</option>
                                    <option value="Centro">Centro</option>
                                    <option value="Rural">Rural</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">Salvar alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGaleria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content galeria-modal">
                <div class="modal-header">
                    <h5 class="modal-title">Fotos da denúncia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="galeria-area">
                        <button type="button" class="btn btn-success galeria-controle" onclick="fotoAnterior()"><i class="bi bi-arrow-left-circle"></i></button>

                        <img id="imagemGaleria" src="" alt="Foto ampliada da denúncia">

                        <button type="button" class="btn btn-success galeria-controle" onclick="proximaFoto()"><i class="bi bi-arrow-right-circle"></i></button>
                    </div>

                    <div id="contadorGaleria" class="text-center text-muted fw-bold mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>

    <script>
        const USUARIO_ADMIN = <?= $usuarioAdmin ? "true" : "false" ?>;
    </script>
    <script src="denuncias.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>