$(document).ready(function () {

    // chave do localStorage e quantidade escolhida na inscricao
    let chaveStorage = "quizLinuxAndamento";
    let totalQuestoes = Number($("#areaQuiz").attr("data-quantidade"));

    // sorteia as questoes sem repetir nenhuma
    function sortearQuestoes(qtd) {
        let sorteadas = [];
        let indicesUsados = [];

        while (sorteadas.length < qtd) {
            let numero = Math.floor(Math.random() * QUESTOES.length);
            if (indicesUsados.indexOf(numero) == -1) {
                indicesUsados.push(numero);
                sorteadas.push(QUESTOES[numero]);
            }
        }

        return sorteadas;
    }

    // salva o andamento no navegador
    function salvarEstado(estado) {
        localStorage.setItem(chaveStorage, JSON.stringify(estado));
    }

    // carrega o quiz salvo ou cria um sorteio novo
    function carregarEstado() {
        let salvo = localStorage.getItem(chaveStorage);

        if (salvo != null) {
            let dados = JSON.parse(salvo);
            if (dados != null && dados.questoes.length == totalQuestoes) {
                return dados;
            }
        }

        let novo = {
            questoes: sortearQuestoes(totalQuestoes),
            indice: 0,
            acertos: 0,
            respostaAtual: null,
            finalizado: false
        };

        salvarEstado(novo);
        return novo;
    }

    let estado = carregarEstado();

    // destaca certo/errado, trava os botoes e mostra a explicacao
    function mostrarFeedback(escolhida) {
        let questao = estado.questoes[estado.indice];
        let botoes = $(".btnAlternativa");

        for (let i = 0; i < botoes.length; i++) {
            let botao = $(botoes[i]);
            let idx = Number(botao.attr("data-indice"));

            botao.prop("disabled", true);

            if (idx == questao.correta) {
                botao.addClass("correta");
            } else if (idx == escolhida) {
                botao.addClass("incorreta");
            }
        }

        let textoExplicacao = "";
        if (escolhida == questao.correta) {
            textoExplicacao = "Acertou! " + questao.explicacao;
        } else {
            textoExplicacao = "Errou. " + questao.explicacao;
        }

        $("#caixaExplicacao").text(textoExplicacao);
        $("#caixaExplicacao").removeClass("d-none");

        $("#contadorAcertos").text("Acertos: " + estado.acertos);
        $("#barraProgresso").val(estado.indice + 1);

        if (estado.indice == totalQuestoes - 1) {
            $("#btnProxima").text("Finalizar");
        } else {
            $("#btnProxima").text("Próxima");
        }

        $("#btnProxima").removeClass("d-none");
    }

    // mostra o resumo final e preenche os campos ocultos
    function mostrarResumo() {
        $("#blocoPergunta").addClass("d-none");
        $("#blocoResumo").removeClass("d-none");

        $("#textoResumo").text("Você acertou " + estado.acertos + " de " + totalQuestoes);
        $("#campoAcertos").val(estado.acertos);
        $("#campoTotal").val(totalQuestoes);
    }

    // desenha a questao atual na tela
    function mostrarQuestao() {
        if (estado.finalizado) {
            mostrarResumo();
            return;
        }

        let questao = estado.questoes[estado.indice];

        $("#progressoTexto").text("Questão " + (estado.indice + 1) + " de " + totalQuestoes);
        $("#contadorAcertos").text("Acertos: " + estado.acertos);
        $("#barraProgresso").val(estado.indice);

        $("#categoriaQuestao").text(questao.categoria);
        $("#enunciadoQuestao").text(questao.enunciado);

        $("#caixaExplicacao").addClass("d-none");
        $("#caixaExplicacao").text("");
        $("#btnProxima").addClass("d-none");

        let lista = $("#listaAlternativas");
        lista.empty();

        for (let i = 0; i < questao.alternativas.length; i++) {
            let botao = $("<button>");
            botao.attr("type", "button");
            botao.addClass("btnAlternativa");
            botao.attr("data-indice", i);
            botao.text(questao.alternativas[i]);
            lista.append(botao);
        }

        // se deu F5 depois de responder, mantem o feedback na tela
        if (estado.respostaAtual != null) {
            mostrarFeedback(estado.respostaAtual);
        }
    }

    // clique em uma alternativa
    $("#listaAlternativas").on("click", ".btnAlternativa", function () {
        if (estado.respostaAtual != null) {
            return;
        }

        let escolhida = Number($(this).attr("data-indice"));
        let questao = estado.questoes[estado.indice];

        estado.respostaAtual = escolhida;

        if (escolhida == questao.correta) {
            estado.acertos = estado.acertos + 1;
        }

        salvarEstado(estado);
        mostrarFeedback(escolhida);
    });

    // clique no botao proxima ou finalizar
    $("#btnProxima").on("click", function () {
        if (estado.indice < totalQuestoes - 1) {
            estado.indice = estado.indice + 1;
            estado.respostaAtual = null;
            salvarEstado(estado);
            mostrarQuestao();
        } else {
            estado.finalizado = true;
            salvarEstado(estado);
            mostrarResumo();
        }
    });

    // limpa o andamento salvo quando envia para o php
    $("#formResultado").on("submit", function () {
        localStorage.removeItem(chaveStorage);
    });

    // comeca o quiz
    mostrarQuestao();

});