$(document).ready(function () {

    // apaga o andamento antigo ao voltar para a tela inicial
    localStorage.removeItem("quizLinuxAndamento");

    // desativa o aviso padrao do navegador para mostrar nossos erros
    let form = $("#formInscricao");
    form.attr("novalidate", true);

    // confere os campos quando clicar em enviar
    form.on("submit", function (event) {
        let valido = true;

        // limpa os avisos antigos
        $(".msgErro").text("");
        $(".form-control, .form-select").removeClass("is-invalid");

        // valida o nome
        let nome = $("#nome").val().trim();
        if (nome.length < 3 || nome.length > 40) {
            $("#erroNome").text("Digite um nome entre 3 e 40 caracteres.");
            $("#nome").addClass("is-invalid");
            valido = false;
        }

        // valida o email
        let campoEmail = $("#email")[0];
        let email = $("#email").val().trim();
        let posArroba = email.indexOf("@");
        if (email == "" || !campoEmail.checkValidity() || posArroba == -1 || email.indexOf(".", posArroba) == -1) {
            $("#erroEmail").text("Digite um e-mail válido.");
            $("#email").addClass("is-invalid");
            valido = false;
        }

        // valida a serie
        let serie = $("#serie").val();
        if (serie != "1º ano" && serie != "2º ano" && serie != "3º ano" && serie != "Outra") {
            $("#erroSerie").text("Escolha a sua série.");
            $("#serie").addClass("is-invalid");
            valido = false;
        }

        // valida a quantidade
        let quantidade = $("input[name='quantidade']:checked").val();
        if (quantidade != "5" && quantidade != "10") {
            $("#erroQuantidade").text("Marque 5 ou 10 questões.");
            valido = false;
        }

        // valida o aceite das regras
        if (!$("#aceite").is(":checked")) {
            $("#erroAceite").text("Você precisa aceitar as regras para jogar.");
            valido = false;
        }

        // impede o envio se tiver algum campo errado
        if (!valido) {
            event.preventDefault();
        }
    });

});