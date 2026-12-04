$(document).ready(function() {
    adicionarEventoBtnCadastrarCard();
    listarCards();
});

/**
 * Carrega a modal de cadastro de card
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

//Modal de Editar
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


//Modal de Cadastrar Post
$(document).on("click", ".btn-adicionar-post", function() {
    var iCardId = $(this).data("card-id");

    $.ajax({
        url: "/post/abrirModalCadastrarPost",
        type: "get",
        dataType: "html",
        data: { card_id: iCardId },
        success: function(html) {
            $("#modal_cadastrar_post").html(html);
            $("#modal_form_cadastrar_post").find("[name='titulo']").trigger("focus");
        },
        error: function() {
            alert("Ocorreu um erro ao tentar abrir o modal de cadastro do post.");
        }
    });
});

function fecharModalCadastrarPost() {
    $("#modal_cadastrar_post").empty();
}

$(document).on(
    "click",
    "#fechar_modal_cadastrar_post, #cancelar_modal_cadastrar_post",
    fecharModalCadastrarPost
);

$(document).on("click", "#modal_form_cadastrar_post", function(evento) {
    if(evento.target === this) {
        fecharModalCadastrarPost();
    }
});

//Modal de Editar Post
$(document).on("click", ".btn-editar-post", function() {
    $.ajax({
        url: "/post/abrirModalEditarPost",
        type: "get",
        dataType: "html",
        data: { post_id: $(this).data("post-id") },
        success: function(html) {
            $("#modal_editar_post").html(html);

            var $ModalEditarPost = $("#modal_form_editar_post");
            var iCardIdAtual = $ModalEditarPost.find("#editar_post_card_id").val();
            var iCardIdVisual = $("[data-post-id='" + $ModalEditarPost.find("[name='id']").val() + "']").first().data("card-id");

            if(iCardIdVisual) {
                $ModalEditarPost.find("#editar_post_card_id").val(iCardIdVisual);
            } else {
                $ModalEditarPost.find("#editar_post_card_id").val(iCardIdAtual);
            }

            $ModalEditarPost.find("#editar_post_titulo").trigger("focus");
        },
        error: function() {
            alert("Ocorreu um erro ao tentar abrir o modal de edição do post.");
        }
    });
});

function fecharModalEditarPost() {
    $("#modal_editar_post").empty();
}

$(document).on(
    "click",
    "#fechar_modal_editar_post, #cancelar_modal_editar_post",
    fecharModalEditarPost
);

$(document).on("click", "#modal_form_editar_post", function(evento) {
    if(evento.target === this) {
        fecharModalEditarPost();
    }
});

    
$(document).on("click", "#solicitar_exclusao_post", function() {
    var sTituloPost = $("#editar_post_titulo").val();
    $("#nome_post_exclusao").text(sTituloPost);
    $("#modal_confirmar_exclusao_post").removeClass("hidden").addClass("flex");
});

function fecharModalConfirmarExclusaoPost() {
    $("#modal_confirmar_exclusao_post").addClass("hidden").removeClass("flex");
}

$(document).on("click", "#cancelar_exclusao_post", fecharModalConfirmarExclusaoPost);

$(document).on("click", "#modal_confirmar_exclusao_post", function(evento) {
    if(evento.target === this) {
        fecharModalConfirmarExclusaoPost();
    }
});

$(document).on("click", "#confirmar_exclusao_post", function() {
    var oFormDeletarPost = $("#form_deletar_post").get(0);

    if(oFormDeletarPost) {
        oFormDeletarPost.submit();
    }
});


// Drag and Drop posts
$(document).on("dragstart", ".post-item", function(evento) {
    var oEventoOriginal = evento.originalEvent;
    oEventoOriginal.dataTransfer.effectAllowed = "move";
    oEventoOriginal.dataTransfer.setData("text/plain", $(this).data("post-id"));
    $(this).addClass("opacity-40");
});

$(document).on("dragend", ".post-item", function() {
    $(this).removeClass("opacity-40");
    $(".lista-posts").removeClass("bg-indigo-500/10 ring-1 ring-inset ring-indigo-400/40");
});

$(document).on("dragover", ".lista-posts", function(evento) {
    evento.preventDefault();
    evento.originalEvent.dataTransfer.dropEffect = "move";
    $(this).addClass("bg-indigo-500/10 ring-1 ring-inset ring-indigo-400/40");
});

$(document).on("dragleave", ".lista-posts", function(evento) {
    if(evento.target === this) {
        $(this).removeClass("bg-indigo-500/10 ring-1 ring-inset ring-indigo-400/40");
    }
});

$(document).on("drop", ".lista-posts", function(evento) {
    evento.preventDefault();

    var $ListaDestino = $(this);
    var iPostId = evento.originalEvent.dataTransfer.getData("text/plain");
    var iCardDestinoId = $ListaDestino.closest(".card-coluna").data("card-id");
    var $Post = $(".post-item").filter(function() {
        return String($(this).data("post-id")) === String(iPostId);
    }).first();

    $ListaDestino.removeClass("bg-indigo-500/10 ring-1 ring-inset ring-indigo-400/40");

    if(!$Post.length || !iCardDestinoId) {
        return;
    }

    var $ListaOrigem = $Post.closest(".lista-posts");
    if(String($Post.data("card-id")) === String(iCardDestinoId)) {
        return;
    }

    var iCardOrigemId = $Post.data("card-id");

    $.ajax({
        url: "/post/atualizarCardPost",
        method: "POST",
        data: {
            id: iPostId,
            card_id: iCardDestinoId
        },
        success: function() {        
            $ListaDestino.find(".estado-lista-vazia").remove();
            $Post.attr("data-card-id", iCardDestinoId).data("card-id", iCardDestinoId);
            $ListaDestino.append($Post);

            if(!$ListaOrigem.find(".post-item").length) {
                $ListaOrigem.html(
                    '<div class="estado-lista-vazia rounded-lg border border-dashed border-white/10 px-3 py-8 text-center">' +
                        '<p class="text-sm text-gray-400">Nenhum post neste card.</p>' +
                    '</div>'
                );
            }     
        },
        error: function() {
            $.toast("Ocorreu um erro ao tentar mover o post.", "error");
        }
    });


});