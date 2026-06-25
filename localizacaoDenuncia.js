const cepInput = document.getElementById("cep");
const enderecoInput = document.getElementById("endereco");
const bairroInput = document.getElementById("bairro");

function limparCep(cep) {
    return cep.replace(/\D/g, "");
}

function formatarCep(cep) {
    cep = limparCep(cep);

    if (cep.length > 5) {
        return cep.substring(0, 5) + "-" + cep.substring(5, 8);
    }

    return cep;
}

function normalizarTexto(texto) {
    return texto
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim()
        .toLowerCase();
}

function selecionarBairro(nomeBairro) {
    const bairroNormalizado = normalizarTexto(nomeBairro);
    const opcao = Array.from(bairroInput.options).find((option) => {
        return normalizarTexto(option.value) === bairroNormalizado;
    });

    bairroInput.value = opcao ? opcao.value : "";
}

cepInput.addEventListener("input", () => {
    cepInput.value = formatarCep(cepInput.value);
});

cepInput.addEventListener("blur", async () => {
    const cep = limparCep(cepInput.value);

    if (cep.length !== 8) {
        return;
    }

    try {
        const resposta = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const dados = await resposta.json();

        if (dados.erro) {
            alert("CEP não encontrado.");
            return;
        }

        if (dados.localidade !== "Botucatu" || dados.uf !== "SP") {
            alert("O sistema aceita apenas endereços de Botucatu/SP.");

            cepInput.value = "";
            enderecoInput.value = "";
            bairroInput.value = "";

            return;
        }

        if (dados.logradouro) {
            enderecoInput.value = dados.logradouro;
        }

        if (dados.bairro) {
            selecionarBairro(dados.bairro);
        }
    } catch (erro) {
        alert("Erro ao buscar CEP.");
    }
});
