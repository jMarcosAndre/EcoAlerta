<?php
include("auth.php");
exigirAdministrador();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard ADM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSSs/bonito.css">
</head>

<body>
    <?php include("navbar.php"); ?>

    <main>
        <div class="container py-5">
            <section class="pagina-denuncias-topo">
                <div>
                    <span class="pagina-etiqueta">Área administrativa</span>
                    <h1>Dashboard EcoAlerta</h1>
                    <p>Acompanhe os dados das denúncias ambientais cadastradas em Botucatu/SP.</p>
                </div>
            </section>

            <section class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <small class="text-muted fw-bold">Total</small>
                            <h2 id="cardTotal" class="fw-bold text-success mb-0">0</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <small class="text-muted fw-bold">Em análise</small>
                            <h2 id="cardAnalise" class="fw-bold text-primary mb-0">0</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <small class="text-muted fw-bold">Resolvidas</small>
                            <h2 id="cardResolvidas" class="fw-bold text-success mb-0">0</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <small class="text-muted fw-bold">Canceladas</small>
                            <h2 id="cardCanceladas" class="fw-bold text-danger mb-0">0</h2>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded shadow-sm p-4 mb-4">
                <h4 class="fw-bold mb-3">Relatórios em PDF</h4>

                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-success" href="relatorio_pdf.php?tipo=geral" target="_blank">PDF Geral</a>
                    <a class="btn btn-outline-success" href="relatorio_pdf.php?tipo=status" target="_blank">PDF por Status</a>
                    <a class="btn btn-outline-success" href="relatorio_pdf.php?tipo=tipos" target="_blank">PDF por Tipo</a>
                    <a class="btn btn-outline-success" href="relatorio_pdf.php?tipo=zonas" target="_blank">PDF por Zona</a>
                    <a class="btn btn-outline-success" href="relatorio_pdf.php?tipo=bairros" target="_blank">PDF por Bairro</a>
                    <a class="btn btn-outline-success" href="relatorio_pdf.php?tipo=logs" target="_blank">PDF de Logs</a>
                </div>
            </section>

            <section class="row g-4">
                <div class="col-lg-6">
                    <div class="bg-white rounded shadow-sm p-3">
                        <h5 class="fw-bold">Denúncias por status</h5>
                        <div id="graficoStatus" style="height: 360px;"></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white rounded shadow-sm p-3">
                        <h5 class="fw-bold">Denúncias por tipo</h5>
                        <div id="graficoTipos" style="height: 360px;"></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white rounded shadow-sm p-3">
                        <h5 class="fw-bold">Denúncias por zona</h5>
                        <div id="graficoZonas" style="height: 360px;"></div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white rounded shadow-sm p-3">
                        <h5 class="fw-bold">Bairros com mais denúncias</h5>
                        <div id="graficoBairros" style="height: 360px;"></div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="bg-white rounded shadow-sm p-3">
                        <h5 class="fw-bold">Denúncias por mês</h5>
                        <div id="graficoMeses" style="height: 360px;"></div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <?php include("footer.php"); ?>

    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <script src="dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>