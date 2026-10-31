$(document).ready(function() {
    adicionarEventoBtnCadastrarCard();
});

/**
 * Carrega a view de cadastro de card
 */
function adicionarEventoBtnCadastrarCard(){
    $("#btnCadastrarCard").click(function() {
        $.ajax({
            url: '/card/abrirModalCadastrarCard',
            type: 'get',
            dataType: 'html',
            success: function(html) {
                $("#modal_cadastrar_card").html(html).find("#modal_form").removeClass("hidden");
            },
            error: function() {
                alert("Ocorreu um erro ao tentar abrir o modal de cadastro do card.");
            }
        });
    });
}

$(document).on("click", "#fechar_modal_cadastrar_card", function() {
    $("#modal_form").addClass("hidden");
});

$(document).on("click", "#cancelar_modal_cadastrar_card", function() {
    $("#modal_form").addClass("hidden");
});

$(document).on("click", "#modal_form", function(evento) {
    if (evento.target === this) {
        $(this).addClass("hidden");
    }
});