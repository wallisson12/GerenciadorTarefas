$(document).ready(function() {
    adicionarEventoBtnCadastrarCard();
    listarCards();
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
                $("#modal_cadastrar_card").html(html).find("#modal_form_cadastrar_card").removeClass("hidden");
            },
            error: function() {
                alert("Ocorreu um erro ao tentar abrir o modal de cadastro do card.");
            }
        });
    });
}

/**
 * Responsavel por listar os cards por ajax
 */
function listarCards(){
    $.ajax({
        url: '/card/listarAjax',
        type: 'get',
        dataType: 'html',
        success: function(html){
            $("#lista_cards").html(html);
        },
        error: function(){
            $.toast("Ocorreu um erro ao tentar listrar os cards","error");
        }
    });
}


$(document).on("click", "#fechar_modal_cadastrar_card", function() {
    $("#modal_form_cadastrar_card").addClass("hidden");
});

$(document).on("click", "#cancelar_modal_cadastrar_card", function() {
    $("#modal_form_cadastrar_card").addClass("hidden");
});

$(document).on("click", "#modal_form_cadastrar_card", function(evento) {
    if (evento.target === this) {
        $(this).addClass("hidden");
    }
});

//Deletar card
$(document).on("click", ".btn-deletar-card", function() {
    $("#confirmar_exclusao_card").data("card-id", $(this).data("card-id"));
    $("#titulo_card_exclusao").text($(this).data("card-titulo"));
    $("#modal_confirmar_exclusao_card").removeClass("hidden").addClass("flex");
});

function fecharModalConfirmarExclusaoCard() {
    $("#modal_confirmar_exclusao_card").addClass("hidden").removeClass("flex");
    $("#confirmar_exclusao_card").removeData("card-id");
}

$(document).on("click", "#cancelar_exclusao_card", function() {
    fecharModalConfirmarExclusaoCard();
});

$(document).on("click", "#modal_confirmar_exclusao_card", function(evento) {
    if(evento.target === this) {
        fecharModalConfirmarExclusaoCard();
    }
});

$(document).on("click", "#confirmar_exclusao_card", function() {
    var iIdCard = $(this).data("card-id");

    if(!iIdCard) {
        fecharModalConfirmarExclusaoCard();
        return;
    }

    window.location.href = "/card/deletar?id=" + iIdCard;
});

//Editar
$(document).on("click", ".btn-editar-card", function() {
    $.ajax({
        url: '/card/abrirModalEditarCard',
        type: 'get',
        dataType: 'html',
        data: {
            id: $(this).data("card-id")
        },
        success: function(html) {
            $("#modal_editar_card").
            html(html).
            find("#modal_form_editar_card").
            removeClass("hidden").
            addClass("flex");

            $("#modal_editar_card").
            find("#editar_card_titulo").
            trigger("focus");
        },
        error: function() {
            alert("Ocorreu um erro ao tentar abrir o modal de edição do card.");
        }
    });
});

function fecharModalEditarCard() {
    $("#modal_form_editar_card")
        .addClass("hidden")
        .removeClass("flex");
}

$(document).on(
    "click",
    "#fechar_modal_editar_card, #cancelar_modal_editar_card",
    fecharModalEditarCard
);

$(document).on("click", "#modal_form_editar_card", function(evento) {
    if(evento.target === this) {
        fecharModalEditarCard();
    }
});