<?php
    /** @var int|null $iCardId */
?>
<div id="modal_form_cadastrar_post" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 px-4 py-6">
    <section class="w-full max-w-lg overflow-hidden rounded-2xl border border-white/10 bg-gray-900 shadow-2xl">
        <header class="flex items-start justify-between gap-4 border-b border-white/10 bg-gradient-to-br from-gray-800 via-gray-800 to-indigo-950 px-6 py-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-indigo-300">Novo item</p>
                <h2 class="mt-1 text-xl font-bold text-white">Criar post</h2>
                <p class="mt-1 text-sm text-gray-300">Adicione um título e descreva o que precisa ser feito.</p>
            </div>
            <button type="button" id="fechar_modal_cadastrar_post" class="rounded-lg p-2 text-gray-300 transition hover:bg-white/10 hover:text-white" aria-label="Fechar modal">
                &times;
            </button>
        </header>

        <form id="form_cadastrar_post" action="/post/cadastrar" method="post" class="space-y-5 p-6">
            <input type="hidden" name="cadastrarPost" value="1">
            <input type="hidden" name="card_id" value="<?php echo (int) $iCardId; ?>">

            <div>
                <label for="cadastrar_post_titulo" class="mb-2 block text-sm font-medium text-gray-200">
                    Título <span class="text-red-400" aria-hidden="true">*</span><span class="sr-only"> obrigatório</span>
                </label>
                <input
                    type="text"
                    id="cadastrar_post_titulo"
                    name="titulo"
                    maxlength="255"
                    required
                    autofocus
                    class="w-full rounded-lg border border-white/10 bg-gray-800 px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-gray-500 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/30"
                    placeholder="Ex.: Preparar apresentação">
            </div>

            <div>
                <label for="cadastrar_post_conteudo" class="mb-2 block text-sm font-medium text-gray-200">Descrição</label>
                <textarea
                    id="cadastrar_post_conteudo"
                    name="conteudo"
                    rows="5"
                    maxlength="5000"
                    class="w-full resize-y rounded-lg border border-white/10 bg-gray-800 px-3 py-2.5 text-sm text-white outline-none transition placeholder:text-gray-500 focus:border-indigo-400 focus:ring-2 focus:ring-indigo-500/30"
                    placeholder="Adicione detalhes para este post (opcional)."></textarea>
            </div>

            <footer class="flex flex-col-reverse gap-3 border-t border-white/10 pt-5 sm:flex-row sm:justify-end">
                <button type="button" id="cancelar_modal_cadastrar_post" class="rounded-lg border border-white/10 px-4 py-2.5 text-sm font-semibold text-gray-200 transition hover:bg-white/5">
                    Cancelar
                </button>
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-gray-900">
                    Criar post
                </button>
            </footer>
        </form>
    </section>
</div>