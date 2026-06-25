const galeriasDenuncias = {};
const denunciasCarregadas = {};
let fotosGaleriaAtual = [];
let indiceFotoAtual = 0;

function nomeStatus(status) {
    const nomes = {
        "enviada": "Enviada",
        "em analise": "Em análise",
        "resolvida": "Resolvida",
        "cancelada": "Cancelada"
    };

    return nomes[status] ?? status;
}

function classeStatus(status) {
    const classes = {
        "enviada": "status-pendente",
        "em analise": "status-investigacao",
        "resolvida": "status-resolvido",
        "cancelada": "status-cancelada"
    };

    return classes[status] ?? "";
}

function abrirGaleria(idGaleria, indiceInicial) {
    fotosGaleriaAtual = galeriasDenuncias[idGaleria] ?? [];
    indiceFotoAtual = indiceInicial;

    if (fotosGaleriaAtual.length === 0) {
        return;
    }

    atualizarFotoGaleria();

    const modalElemento = document.getElementById("modalGaleria");
    const modal = new bootstrap.Modal(modalElemento);
    modal.show();
}

function atualizarFotoGaleria() {
    const imagem = document.getElementById("imagemGaleria");
    const contador = document.getElementById("contadorGaleria");

    imagem.src = fotosGaleriaAtual[indiceFotoAtual];
    contador.textContent = `${indiceFotoAtual + 1} de ${fotosGaleriaAtual.length}`;
}

function proximaFoto() {
    if (fotosGaleriaAtual.length === 0) {
        return;
    }

    indiceFotoAtual++;

    if (indiceFotoAtual >= fotosGaleriaAtual.length) {
        indiceFotoAtual = 0;
    }

    atualizarFotoGaleria();
}

function fotoAnterior() {
    if (fotosGaleriaAtual.length === 0) {
        return;
    }

    indiceFotoAtual--;

    if (indiceFotoAtual < 0) {
        indiceFotoAtual = fotosGaleriaAtual.length - 1;
    }

    atualizarFotoGaleria();
}

function carregar() {
    const tipo = document.getElementById("tipo").value;
    const status = document.getElementById("status").value;
    const usuarioAdmin = typeof USUARIO_ADMIN !== "undefined" && USUARIO_ADMIN;

    fetch(`getDenuncias.php?tipo=${encodeURIComponent(tipo)}&status=${encodeURIComponent(status)}`)
        .then(res => res.json())
        .then(data => {
            let html = "";

            Object.keys(denunciasCarregadas).forEach(id => {
                delete denunciasCarregadas[id];
            });

            if (data.length === 0) {
                html = `
                    <div class="sem-denuncias">
                        <h5>Nenhuma denúncia encontrada</h5>
                        <p>Tente alterar os filtros para visualizar outros registros.</p>
                    </div>
                `;
            } else {
                data.forEach(d => {
                    denunciasCarregadas[d.id] = d;

                    const fotos = Array.isArray(d.fotos) ? d.fotos : [];
                    const idGaleria = `denuncia_${d.id}`;

                    galeriasDenuncias[idGaleria] = fotos;

                    const imagens = fotos.length > 0 ? `
                        <div class="fotos-denuncia">
                            ${fotos.map((foto, indice) => `
                                <button type="button" class="foto-denuncia-botao" onclick="abrirGaleria('${idGaleria}', ${indice})">
                                    <img src="${foto}" alt="Foto da denúncia">
                                </button>
                            `).join("")}
                        </div>
                    ` : "";

                    const controleStatus = usuarioAdmin ? `
                        <div class="acao-status">
                            <label>Alterar status</label>
                            <select onchange="alterarStatus(${d.id}, this.value)">
                                <option value="enviada" ${d.status === "enviada" ? "selected" : ""}>Enviada</option>
                                <option value="em analise" ${d.status === "em analise" ? "selected" : ""}>Em análise</option>
                                <option value="resolvida" ${d.status === "resolvida" ? "selected" : ""}>Resolvida</option>
                                <option value="cancelada" ${d.status === "cancelada" ? "selected" : ""}>Cancelada</option>
                            </select>
                        </div>
                    ` : "";

                    const botaoEditar = !usuarioAdmin ? `
                        <button type="button" class="btn btn-success btn-sm" onclick="abrirEdicao(${d.id})">
                            Editar
                        </button>
                    ` : "";

                    html += `
                    <article class="card-denuncia">
                        <div class="card-denuncia-topo">
                            <div class="tags-denuncia">
                                <span class="tag-tipo">${d.tipo ?? "Sem tipo"}</span>
                                <span class="tag-tipo ${classeStatus(d.status)}">${nomeStatus(d.status)}</span>
                            </div>

                            <small>${d.data}</small>
                        </div>

                        <h5>${d.titulo}</h5>
                        <p>${d.descricao}</p>

                        ${imagens}

                        <div class="card-denuncia-rodape">
                            <span>
                                ${d.endereco ? `${d.endereco} - ` : ""}
                                ${d.bairro ? `${d.bairro} - ` : ""}
                                ${d.cidade ?? "Botucatu"}, ${d.estado ?? "SP"}
                            </span>
                                
                            <div class="d-flex gap-4 flex-wrap align-items-center ms-auto">
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="abrirDetalhes(${d.id})">
                                    Ver detalhes
                                </button>

                                ${botaoEditar}
                            </div>

                            ${controleStatus}
                        </div>
                    </article>
                    `;
                });
            }

            document.getElementById("lista").innerHTML = html;
        });
}

function abrirDetalhes(id) {
    const d = denunciasCarregadas[id];

    if (!d) {
        return;
    }

    const fotos = Array.isArray(d.fotos) && d.fotos.length > 0
        ? `<div class="fotos-denuncia mb-3">${d.fotos.map(foto => `<img src="${foto}" alt="Foto da denúncia">`).join("")}</div>`
        : "<p class='text-muted'>Nenhuma foto enviada.</p>";

    document.getElementById("conteudoModalDenuncia").innerHTML = `
        <div class="tags-denuncia mb-3">
            <span class="tag-tipo">${d.tipo ?? "Sem tipo"}</span>
            <span class="tag-tipo ${classeStatus(d.status)}">${nomeStatus(d.status)}</span>
        </div>

        <h4 class="fw-bold">${d.titulo}</h4>
        <p>${d.descricao}</p>

        ${fotos}

        <p><strong>Endereço:</strong> ${d.endereco ?? "-"}</p>
        <p><strong>Ponto de referência:</strong> ${d.ponto_referencia ?? "-"}</p>
        <p><strong>Bairro:</strong> ${d.bairro ?? "-"}</p>
        <p><strong>Zona:</strong> ${d.zona ?? "-"}</p>
        <p><strong>CEP:</strong> ${d.cep ?? "-"}</p>
        <p><strong>Cidade:</strong> ${d.cidade ?? "Botucatu"} - ${d.estado ?? "SP"}</p> 
        <p><strong>Data:</strong> ${d.data}</p>
    `;

    new bootstrap.Modal(document.getElementById("modalDenuncia")).show();
}

function abrirEdicao(id) {
    const d = denunciasCarregadas[id];

    if (!d) {
        return;
    }

    document.getElementById("editar_id_denuncia").value = d.id;
    document.getElementById("editar_titulo").value = d.titulo ?? "";
    document.getElementById("editar_descricao").value = d.descricao ?? "";
    document.getElementById("editar_endereco").value = d.endereco ?? "";
    document.getElementById("editar_ponto_referencia").value = d.ponto_referencia ?? "";
    document.getElementById("editar_bairro").value = d.bairro ?? "";
    document.getElementById("editar_zona").value = d.zona ?? "Centro";

    new bootstrap.Modal(document.getElementById("modalEditarDenuncia")).show();
}

function alterarStatus(id, status) {
    fetch(`updatestatus.php?id=${encodeURIComponent(id)}&status=${encodeURIComponent(status)}`)
        .then(() => carregar());
}

document.addEventListener("submit", function (e) {
    if (e.target.id !== "formEditarDenuncia") {
        return;
    }

    e.preventDefault();

    const dados = new FormData(e.target);

    fetch("atualizarDenunciaUsuario.php", {
        method: "POST",
        body: dados
    })
        .then(res => res.text())
        .then(res => {
            if (res.trim() === "OK") {
                bootstrap.Modal.getInstance(document.getElementById("modalEditarDenuncia")).hide();
                carregar();
                return;
            }

            alert(res);
        });
});

window.onload = carregar;