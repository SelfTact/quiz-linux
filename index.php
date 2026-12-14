<?php
// inicia a sessao e cria as variaveis vazias
session_start();

$nome = "";
$email = "";
$serie = "";
$quantidade = "";
$aceite = false;
$erros = [];

// valida os campos quando o formulario for enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["nome"])) {
        $nome = trim($_POST["nome"]);
    }
    if (isset($_POST["email"])) {
        $email = trim($_POST["email"]);
    }
    if (isset($_POST["serie"])) {
        $serie = $_POST["serie"];
    }
    if (isset($_POST["quantidade"])) {
        $quantidade = $_POST["quantidade"];
    }
    if (isset($_POST["aceite"])) {
        $aceite = true;
    }

    // valida o nome entre 3 e 40 letras
    $tamanhoNome = mb_strlen($nome);
    if ($tamanhoNome < 3 || $tamanhoNome > 40) {
        $erros["nome"] = "Digite um nome entre 3 e 40 caracteres.";
    }

    // valida o formato do email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros["email"] = "Digite um e-mail válido.";
    }

    // valida a serie escolhida
    if ($serie != "1º ano" && $serie != "2º ano" && $serie != "3º ano" && $serie != "Outra") {
        $erros["serie"] = "Escolha a sua série.";
    }

    // valida a quantidade de questoes
    if ($quantidade != "5" && $quantidade != "10") {
        $erros["quantidade"] = "Marque 5 ou 10 questões.";
    }

    // valida o aceite das regras
    if (!$aceite) {
        $erros["aceite"] = "Você precisa aceitar as regras para jogar.";
    }

    // se nao tiver erro, salva na sessao e abre o quiz
    if (count($erros) == 0) {
        $_SESSION["inscricao"] = [
            "nome" => $nome,
            "email" => $email,
            "serie" => $serie,
            "quantidade" => (int) $quantidade
        ];
        $_SESSION["tentativas"] = [];

        header("Location: quiz.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Linux - Inscrição</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <!-- barra do topo -->
    <header class="topo">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="marcaTerminal">linux@terminal:~$</span>
        </div>
    </header>

    <!-- area principal com o formulario -->
    <main class="container py-4">
        <div class="caixa caixaEstreita mx-auto">

            <h1 class="tituloPagina">Quiz sobre Linux</h1>
            <p class="subtitulo">Preencha os dados abaixo para testar seus conhecimentos de Linux.</p>

            <form id="formInscricao" action="index.php" method="POST">

                <!-- campo nome -->
                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input
                        type="text"
                        id="nome"
                        name="nome"
                        class="form-control <?php if (isset($erros["nome"])) {
                                                echo "is-invalid";
                                            } ?>"
                        placeholder="Seu nome"
                        value="<?php echo htmlspecialchars($nome); ?>"
                        required
                        minlength="3"
                        maxlength="40">
                    <span id="erroNome" class="msgErro">
                        <?php if (isset($erros["nome"])) {
                            echo htmlspecialchars($erros["nome"]);
                        } ?>
                    </span>
                </div>

                <!-- campo email -->
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control <?php if (isset($erros["email"])) {
                                                echo "is-invalid";
                                            } ?>"
                        placeholder="nome@exemplo.com"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required>
                    <span id="erroEmail" class="msgErro">
                        <?php if (isset($erros["email"])) {
                            echo htmlspecialchars($erros["email"]);
                        } ?>
                    </span>
                </div>

                <!-- campo serie -->
                <div class="mb-3">
                    <label for="serie" class="form-label">Série</label>
                    <select
                        id="serie"
                        name="serie"
                        class="form-select <?php if (isset($erros["serie"])) {
                                                echo "is-invalid";
                                            } ?>"
                        required>
                        <option value="">Selecione...</option>
                        <option value="1º ano" <?php if ($serie == "1º ano") {
                                                    echo "selected";
                                                } ?>>1º ano</option>
                        <option value="2º ano" <?php if ($serie == "2º ano") {
                                                    echo "selected";
                                                } ?>>2º ano</option>
                        <option value="3º ano" <?php if ($serie == "3º ano") {
                                                    echo "selected";
                                                } ?>>3º ano</option>
                        <option value="Outra" <?php if ($serie == "Outra") {
                                                    echo "selected";
                                                } ?>>Outra</option>
                    </select>
                    <span id="erroSerie" class="msgErro">
                        <?php if (isset($erros["serie"])) {
                            echo htmlspecialchars($erros["serie"]);
                        } ?>
                    </span>
                </div>

                <!-- campo quantidade -->
                <div class="mb-3">
                    <span class="form-label d-block">Quantidade de questões</span>

                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="qtd5"
                            name="quantidade"
                            value="5"
                            class="form-check-input"
                            <?php if ($quantidade == "5") {
                                echo "checked";
                            } ?>
                            required>
                        <label for="qtd5" class="form-check-label">5 questões</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="qtd10"
                            name="quantidade"
                            value="10"
                            class="form-check-input"
                            <?php if ($quantidade == "10") {
                                echo "checked";
                            } ?>
                            required>
                        <label for="qtd10" class="form-check-label">10 questões</label>
                    </div>

                    <span id="erroQuantidade" class="msgErro">
                        <?php if (isset($erros["quantidade"])) {
                            echo htmlspecialchars($erros["quantidade"]);
                        } ?>
                    </span>
                </div>

                <!-- campo aceite -->
                <div class="mb-4">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="aceite"
                            name="aceite"
                            value="sim"
                            class="form-check-input"
                            <?php if ($aceite) {
                                echo "checked";
                            } ?>
                            required>
                        <label for="aceite" class="form-check-label">
                            Aceito as regras do quiz (responder sem consulta e uma pergunta por vez).
                        </label>
                    </div>
                    <span id="erroAceite" class="msgErro">
                        <?php if (isset($erros["aceite"])) {
                            echo htmlspecialchars($erros["aceite"]);
                        } ?>
                    </span>
                </div>

                <button type="submit" class="btn btnPrincipal w-100">Iniciar quiz</button>

            </form>

        </div>
    </main>

    <!-- rodape -->
    <footer class="rodape">
        <p>Desenvolvimento Web 1 - Trabalho Prático</p>
    </footer>

    <script src="js/jquery-4.0.0.js"></script>
    <script src="js/inscricao.js"></script>

</body>

</html>