<?php
/** @var array $aoCards */
?>

<?php if(empty($aoCards)) { ?>
    <div class="flex min-h-[24rem] items-center justify-center text-gray-300">
        <p>Nenhum card cadastrado.</p>
    </div>
<?php } else { ?>
    <div class="flex min-h-[24rem] w-max min-w-full gap-5">
        <?php foreach($aoCards as $oCard) { ?>
            <?php
                $sTituloCard = htmlspecialchars($oCard->getTitulo(), ENT_QUOTES, 'UTF-8');
                $iIdCard = (int)$oCard->getId();
            ?>
            <section class="flex h-[28rem] w-[19rem] shrink-0 flex-col overflow-hidden rounded-xl bg-gray-950/90 shadow-xl ring-1 ring-white/10">
                <header class="flex items-center justify-between gap-3 border-b border-white/10 px-4 py-4">
                    <h2 class="truncate text-base font-bold text-white" title="<?php echo $sTituloCard; ?>">
                        <?php echo $sTituloCard; ?>
                    </h2>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="btn-editar-card rounded p-1 text-gray-400 hover:bg-gray-800 hover:text-white"
                            data-card-id="<?php echo $iIdCard; ?>"
                            aria-label="Editar card <?php echo $sTituloCard; ?>"
                            title="Editar card">
                            &#9998;
                        </button>
                        <button
                            type="button"
                            class="btn-deletar-card rounded p-1 text-gray-400 hover:bg-red-900/60 hover:text-red-300"
                            data-card-id="<?php echo $iIdCard; ?>"
                            data-card-titulo="<?php echo $sTituloCard; ?>"
                            aria-label="Excluir card <?php echo $sTituloCard; ?>"
                            title="Excluir card">
                            &#128465;
                        </button>
                    </div>
                </header>

                <!-- Corpo do card, onde serão exibidos os itens do card (posts) -->
                <div class="flex-1 overflow-y-auto p-3">
                    <div class="mb-3 rounded-lg bg-gray-800 px-3 py-4 text-sm text-gray-300">
                        <p>Post 1</p>
                        <p class="mt-2 text-xs text-gray-500">Nenhuma tarefa cadastrada.</p>
                    </div>

                    <div class="mb-3 rounded-lg bg-gray-800 px-3 py-4 text-sm text-gray-300">
                        <p>Post 2</p>
                        <p class="mt-2 text-xs text-gray-500">Nenhuma tarefa cadastrada.</p>
                    </div>

                    <div class="rounded-lg bg-gray-800 px-3 py-4 text-sm text-gray-300">
                        <p>Post 3</p>
                        <p class="mt-2 text-xs text-gray-500">Nenhuma tarefa cadastrada.</p>
                    </div>

                </div>

                <footer class="border-t border-white/10 px-4 py-3">
                    <button type="button" class="flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white">
                        <span class="text-xl leading-none">+</span>
                        <span>Adicionar um cartão</span>
                    </button>
                </footer>
            </section>
        <?php } ?>
    </div>
<?php } ?>
