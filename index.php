<?php
include("conexao_banco.php");

// total de denúncias
$total = $conn->query("SELECT COUNT(*) as c FROM denuncias")
             ->fetch_assoc()['c'];

// em investigação
$investigacao = $conn->query("SELECT COUNT(*) as c FROM denuncias WHERE status = 'em analise'")
                    ->fetch_assoc()['c'];

// resolvidos
$resolvidos = $conn->query("SELECT COUNT(*) as c FROM denuncias WHERE status = 'resolvida'")
                  ->fetch_assoc()['c'];

// taxa de resolução
$taxa = ($total > 0) ? round(($resolvidos / $total) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>EcoAlerta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="CSSs/bonito.css">
</head>

<body>

    <?php include("navbar.php"); ?>

<main>
    <div id="carrosselPrincipal" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">
            
            <div class="carousel-item active imagem_carrosel" style="background-image: url('Imagens/gigantekk.jpg'); padding: 120px 0 100px 0;">
                <div class="container text-center text-white">
                    <h2 class="fw-bold mb-3">Faça a Diferença Hoje</h2>
                    <p class="mb-4 fs-5">
                        Cada denúncia contribui para um ambiente mais saudável e sustentável.<br>
                        Não fique em silêncio diante de crimes ambientais.
                    </p>
                    <a href="CriarDenuncias.php" class="btn btn-success fw-bold px-4 py-2" style="background-color: #0a7d34; border: none; box-shadow: 0 4px 6px rgba(10, 125, 52, 0.2);">
                        Fazer uma Denúncia Agora
                    </a>
                </div>
            </div>

            <div class="carousel-item imagem_carrosel" style="background-image: url('Imagens/parque-municipal.png'); padding: 120px 0 100px 0;">
                <div class="container text-center text-white">
                    <h2 class="fw-bold mb-3">Últimas Notícias Ambientais</h2>
                    <p class="mb-4 fs-5 opacity-75">
                        Nova área de preservação é criada no estado.<br>
                        Confira os avanços nas políticas de reciclagem local.
                    </p>
                    <a href="#" class="btn btn-light text-success fw-bold px-4 py-2">
                        Ler Notícias
                    </a>
                </div>
            </div>

            <div class="carousel-item imagem_carrosel" style="background-image: url('Imagens/cachoeira 1.jpg'); padding: 120px 0 100px 0;">
                <div class="container text-center text-white">
                    <h2 class="fw-bold mb-3">Resultados</h2>
                    <p class="mb-4 fs-5 opacity-75">
                        Graças às suas denúncias, mais de 50 áreas de descarte<br>
                        irregular foram limpas este mês.
                    </p>
                    <a href="verDenuncias.php" class="btn btn-outline-light fw-bold px-4 py-2">
                        Ver Casos Resolvidos
                    </a>
                </div>
            </div>
            
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carrosselPrincipal" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carrosselPrincipal" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Próximo</span>
        </button>
    </div>

    <div class="container" style="margin-top: -60px; position: relative; z-index: 10;">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0 d-flex flex-row align-items-center rounded-3">
                    <div class="icon-box me-3">📄</div>
                    <div>
                        <h6 class="text-muted mb-1" style="font-size: 13px;">Denúncias Recebidas</h6>
                        <h3 class="mb-0 fw-bold"><?= $total ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0 d-flex flex-row align-items-center rounded-3">
                    <div class="icon-box me-3">⚠️</div>
                    <div>
                        <h6 class="text-muted mb-1" style="font-size: 13px;">Em Investigação</h6>
                        <h3 class="mb-0 fw-bold"><?= $investigacao ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0 d-flex flex-row align-items-center rounded-3">
                    <div class="icon-box me-3">🛡️</div>
                    <div>
                        <h6 class="text-muted mb-1" style="font-size: 13px;">Casos Resolvidos</h6>
                        <h3 class="mb-0 fw-bold"><?= $resolvidos ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 shadow-sm border-0 d-flex flex-row align-items-center rounded-3">
                    <div class="icon-box me-3">📈</div>
                    <div>
                        <h6 class="text-muted mb-1" style="font-size: 13px;">Taxa de Resolução</h6>
                        <h3 class="mb-0 fw-bold"><?= $taxa ?>%</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    ...

        <section class="container py-5 mt-5 text-center">
            <h2 class="fw-bold mb-5">Como Funciona</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-circle mx-auto mb-3">1</div>
                    <h5 class="fw-bold">Relate o Problema</h5>
                    <p class="text-muted px-3">Preencha o formulário com detalhes sobre a violação ambiental que você presenciou.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-circle mx-auto mb-3">2</div>
                    <h5 class="fw-bold">Análise e Investigação</h5>
                    <p class="text-muted px-3">Nossa equipe analisa cada denúncia e encaminha para as autoridades competentes.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-circle mx-auto mb-3">3</div>
                    <h5 class="fw-bold">Acompanhe o Status</h5>
                    <p class="text-muted px-3">Acompanhe o progresso da sua denúncia e veja quando for resolvida.</p>
                </div>
            </div>
        </section>

        <section class="py-5 text-center mt-4" style="background-color: #f2fbf5;">
            <div class="container py-4">
                <h2 class="fw-bold mb-3">Faça a Diferença Hoje</h2>
                <p class="text-muted mb-4 fs-5">
                    Cada denúncia contribui para um ambiente mais saudável e sustentável.<br>
                    Não fique em silêncio diante de crimes ambientais.
                </p>
                <a href="CriarDenuncias.php" class="btn btn-success fw-bold px-4 py-2" style="background-color: #0a7d34;">Fazer uma Denúncia Agora</a>
            </div>
        </section>

    </main>

    <?php include("footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
