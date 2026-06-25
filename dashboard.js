google.charts.load("current", { packages: ["corechart"] });
google.charts.setOnLoadCallback(carregarDashboard);

const nomesStatus = {
    "enviada": "Enviada",
    "em analise": "Em análise",
    "resolvida": "Resolvida",
    "cancelada": "Cancelada"
};

function formatarStatus(status) {
    return nomesStatus[status] ?? status;
}

function montarTabela(titulo, linhas, formatador = null) {
    const tabela = [[titulo, "Total"]];

    if (!linhas || linhas.length === 0) {
        tabela.push(["Sem dados", 0]);
        return tabela;
    }

    linhas.forEach(item => {
        const nome = formatador ? formatador(item.nome) : item.nome;
        tabela.push([nome, Number(item.total)]);
    });

    return tabela;
}

function desenharPizza(idElemento, titulo, linhas, formatador = null) {
    const data = google.visualization.arrayToDataTable(
        montarTabela("Categoria", linhas, formatador)
    );

    const options = {
        title: titulo,
        pieHole: 0.35,
        legend: { position: "right" },
        chartArea: { width: "90%", height: "78%" },
        colors: ["#0a7d34", "#1565c0", "#f9a825", "#c62828", "#6a1b9a"]
    };

    const chart = new google.visualization.PieChart(document.getElementById(idElemento));
    chart.draw(data, options);
}

function desenharColunas(idElemento, titulo, linhas) {
    const data = google.visualization.arrayToDataTable(
        montarTabela("Categoria", linhas)
    );

    const options = {
        title: titulo,
        legend: { position: "none" },
        chartArea: { width: "78%", height: "70%" },
        colors: ["#0a7d34"],
        vAxis: { minValue: 0 }
    };

    const chart = new google.visualization.ColumnChart(document.getElementById(idElemento));
    chart.draw(data, options);
}

function desenharBarras(idElemento, titulo, linhas) {
    const data = google.visualization.arrayToDataTable(
        montarTabela("Local", linhas)
    );

    const options = {
        title: titulo,
        legend: { position: "none" },
        chartArea: { width: "70%", height: "72%" },
        colors: ["#1565c0"],
        hAxis: { minValue: 0 }
    };

    const chart = new google.visualization.BarChart(document.getElementById(idElemento));
    chart.draw(data, options);
}

function desenharLinha(idElemento, titulo, linhas) {
    const data = google.visualization.arrayToDataTable(
        montarTabela("Mês", linhas)
    );

    const options = {
        title: titulo,
        legend: { position: "none" },
        chartArea: { width: "78%", height: "70%" },
        colors: ["#0a7d34"],
        pointSize: 6,
        curveType: "function",
        vAxis: { minValue: 0 }
    };

    const chart = new google.visualization.LineChart(document.getElementById(idElemento));
    chart.draw(data, options);
}

function preencherCards(cards) {
    document.getElementById("cardTotal").textContent = cards.total ?? 0;
    document.getElementById("cardAnalise").textContent = cards.em_analise ?? 0;
    document.getElementById("cardResolvidas").textContent = cards.resolvidas ?? 0;
    document.getElementById("cardCanceladas").textContent = cards.canceladas ?? 0;
}

function carregarDashboard() {
    fetch("getDashboard.php")
        .then(res => res.json())
        .then(dados => {
            preencherCards(dados.cards);

            desenharPizza("graficoStatus", "Distribuição por status", dados.status, formatarStatus);
            desenharColunas("graficoTipos", "Quantidade por tipo de problema", dados.tipos);
            desenharPizza("graficoZonas", "Distribuição por zona", dados.zonas);
            desenharBarras("graficoBairros", "Bairros com mais denúncias", dados.bairros);
            desenharLinha("graficoMeses", "Evolução mensal das denúncias", dados.meses);
        });
}

window.addEventListener("resize", () => {
    if (google.visualization) {
        carregarDashboard();
    }
});