<?php
// bloqueia quem nao fez inscricao
session_start();

if (!isset($_SESSION["inscricao"])) {
    header("Location: index.php");
    exit;
}

// pega os dados salvos na sessao
$nome = $_SESSION["inscricao"]["nome"];
$quantidade = (int) $_SESSION["inscricao"]["quantidade"];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Linux - Perguntas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <!-- barra do topo com o nome do aluno -->
    <header class="topo">
        <div class="container d-flex justify-content-between align-items-center gap-2">
            <span class="marcaTerminal">linux@terminal:~$</span>
            <div class="usuarioTopo">
                <span><?php echo htmlspecialchars($nome); ?></span>
                <a href="sair.php" class="linkSair">Sair</a>
            </div>
        </div>
    </header>

    <!-- area do quiz que envia a quantidade para o js -->
    <main id="areaQuiz" class="container py-4" data-quantidade="<?php echo $quantidade; ?>">
        <div class="caixa caixaQuiz mx-auto">

            <!-- bloco da pergunta atual -->
            <div id="blocoPergunta">

                <div class="infoAndamento">
                    <span id="progressoTexto"></span>
                    <span id="contadorAcertos"></span>
                </div>

                <progress id="barraProgresso" class="barraProgresso" value="0" max="<?php echo $quantidade; ?>"></progress>

                <span id="categoriaQuestao" class="etiquetaCategoria"></span>

                <h1 id="enunciadoQuestao" class="enunciado"></h1>

                <div id="listaAlternativas" class="gradeAlternativas"></div>

                <div id="caixaExplicacao" class="caixaExplicacao d-none"></div>

                <div class="areaBotaoProxima">
                    <button type="button" id="btnProxima" class="btn btnPrincipal d-none">Próxima</button>
                </div>

            </div>

            <!-- bloco do resumo no final do quiz -->
            <div id="blocoResumo" class="text-center d-none">
                <h1 class="tituloPagina mb-3">Quiz finalizado!</h1>
                <p id="textoResumo" class="textoResumo mb-4"></p>

                <form id="formResultado" action="resultado.php" method="POST">
                    <input type="hidden" id="campoAcertos" name="acertos" value="0">
                    <input type="hidden" id="campoTotal" name="total" value="<?php echo $quantidade; ?>">
                    <button type="submit" class="btn btnPrincipal w-100">Ver resultado</button>
                </form>
            </div>

        </div>
    </main>

    <!-- rodape -->
    <footer class="rodape">
        <p>Desenvolvimento Web 1 - Trabalho Prático</p>
    </footer>

    <script src="js/jquery-4.0.0.js"></script>
    <script src="js/questoes.js"></script>
    <script src="js/quiz.js"></script>

</body>

</html>