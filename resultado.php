<?php
// inicia a sessao e bloqueia quem nao se inscreveu
session_start();
date_default_timezone_set("America/Sao_Paulo");

if (!isset($_SESSION["inscricao"])) {
    header("Location: index.php");
    exit;
}

$nome = $_SESSION["inscricao"]["nome"];
$quantidadeInscricao = (int) $_SESSION["inscricao"]["quantidade"];

$erro = "";
$resultadoAtual = null;

// recebe e valida os dados enviados pelo quiz
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acertos"]) && isset($_POST["total"])) {
        $acertosTexto = $_POST["acertos"];
        $totalTexto = $_POST["total"];

        // confere se vieram apenas numeros inteiros positivos ou zero
        if (is_string($acertosTexto) && is_string($totalTexto) && ctype_digit($acertosTexto) && ctype_digit($totalTexto)) {
            $acertos = (int) $acertosTexto;
            $total = (int) $totalTexto;

            if ($total == $quantidadeInscricao && $acertos >= 0 && $acertos <= $total) {
                // calcula o percentual e a classificacao
                $percentual = (int) round(($acertos / $total) * 100);

                if ($percentual >= 90) {
                    $classificacao = "Root";
                } elseif ($percentual >= 70) {
                    $classificacao = "Sudoer";
                } elseif ($percentual >= 50) {
                    $classificacao = "Usuário comum";
                } else {
                    $classificacao = "Convidado";
                }

                // salva a tentativa na sessao
                $resultadoAtual = [
                    "acertos" => $acertos,
                    "total" => $total,
                    "percentual" => $percentual,
                    "classificacao" => $classificacao,
                    "horario" => date("H:i:s")
                ];

                if (!isset($_SESSION["tentativas"])) {
                    $_SESSION["tentativas"] = [];
                }

                $_SESSION["tentativas"][] = $resultadoAtual;
            } else {
                $erro = "Os valores enviados não batem com a sua inscrição.";
            }
        } else {
            $erro = "Os dados enviados precisam ser números inteiros.";
        }
    } else {
        $erro = "Faltam dados para calcular o resultado.";
    }
} else {
    $erro = "Termine o quiz primeiro para ver o seu resultado.";
}

// pega todas as tentativas e acha o maior percentual
$tentativas = [];
if (isset($_SESSION["tentativas"])) {
    $tentativas = $_SESSION["tentativas"];
}

$melhorPercentual = -1;
for ($i = 0; $i < count($tentativas); $i++) {
    if ($tentativas[$i]["percentual"] > $melhorPercentual) {
        $melhorPercentual = $tentativas[$i]["percentual"];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Linux - Resultado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <!-- barra do topo -->
    <header class="topo">
        <div class="container d-flex justify-content-between align-items-center gap-2">
            <span class="marcaTerminal">linux@terminal:~$</span>
            <div class="usuarioTopo">
                <span><?php echo htmlspecialchars($nome); ?></span>
                <a href="sair.php" class="linkSair">Sair</a>
            </div>
        </div>
    </header>

    <main class="container py-4">

        <!-- caixa do resultado -->
        <div class="caixa caixaEstreita mx-auto text-center mb-4">

            <?php if ($erro != ""): ?>

                <h1 class="tituloPagina mb-3">Erro</h1>
                <div class="alertaErro mb-4">
                    <?php echo htmlspecialchars($erro); ?>
                </div>

            <?php else: ?>

                <h1 class="tituloPagina">Seu resultado</h1>
                <p class="percentualGrande"><?php echo $resultadoAtual["percentual"]; ?>%</p>
                <p class="classificacaoTexto"><?php echo htmlspecialchars($resultadoAtual["classificacao"]); ?></p>
                <p class="subtitulo mb-4">
                    <?php echo htmlspecialchars($nome); ?>, você acertou
                    <strong><?php echo $resultadoAtual["acertos"]; ?> de <?php echo $resultadoAtual["total"]; ?></strong> questões.
                </p>

            <?php endif; ?>

            <div class="d-grid gap-2">
                <a href="quiz.php" class="btn btnPrincipal">Jogar novamente</a>
                <a href="sair.php" class="btn btnSecundario">Sair</a>
            </div>

        </div>

        <!-- tabela com o historico da sessao -->
        <?php if (count($tentativas) > 0): ?>

            <div class="caixa caixaEstreita mx-auto">
                <h2 class="tituloSecao mb-3">Suas tentativas nesta sessão</h2>

                <div class="table-responsive">
                    <table class="table table-dark tabelaTentativas align-middle mb-2">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Horário</th>
                                <th>Acertos</th>
                                <th>%</th>
                                <th>Classificação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php for ($i = 0; $i < count($tentativas); $i++): ?>
                                <?php
                                $classeLinha = "";
                                if ($tentativas[$i]["percentual"] == $melhorPercentual) {
                                    $classeLinha = "melhorTentativa";
                                }
                                ?>
                                <tr class="<?php echo $classeLinha; ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td><?php echo htmlspecialchars($tentativas[$i]["horario"]); ?></td>
                                    <td><?php echo $tentativas[$i]["acertos"]; ?>/<?php echo $tentativas[$i]["total"]; ?></td>
                                    <td><?php echo $tentativas[$i]["percentual"]; ?>%</td>
                                    <td><?php echo htmlspecialchars($tentativas[$i]["classificacao"]); ?></td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

                <p class="notaTabela mb-0">A linha em destaque mostra o seu melhor resultado.</p>
            </div>

        <?php endif; ?>

    </main>

    <!-- rodape -->
    <footer class="rodape">
        <p>Desenvolvimento Web 1 - Trabalho Prático</p>
    </footer>

</body>

</html>