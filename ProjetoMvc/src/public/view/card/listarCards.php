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
                $aoPosts = $oCard->getPosts();
            ?>
            <section class="card-coluna flex h-[28rem] w-[19rem] shrink-0 flex-col overflow-hidden rounded-xl bg-gray-950/90 shadow-xl ring-1 ring-white/10" data-card-id="<?php echo $iIdCard; ?>">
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
                <div class="lista-posts flex-1 overflow-y-auto p-3 transition-colors">
                    <?php if(empty($aoPosts)) { ?>
                        <div class="estado-lista-vazia rounded-lg border border-dashed border-white/10 px-3 py-8 text-center">
                            <p class="text-sm text-gray-400">Nenhum post neste card.</p>
                        </div>
                    <?php } else { ?>
                        <?php foreach($aoPosts as $oPost) { ?>
                            <?php
                                $sTituloPost = htmlspecialchars($oPost->getTitulo(), ENT_QUOTES, 'UTF-8');
                                $aPalavrasConteudo = preg_split('/\s+/', trim($oPost->getConteudo()), -1, PREG_SPLIT_NO_EMPTY);
                                $bConteudoTruncado = count($aPalavrasConteudo) > 20;
                                $sResumoConteudo = implode(' ', array_slice($aPalavrasConteudo, 0, 20));
                                if(mb_strlen($sResumoConteudo, 'UTF-8') > 120) {
                                    $sResumoConteudo = mb_substr($sResumoConteudo, 0, 119, 'UTF-8');
                                    $bConteudoTruncado = true;
                                }
                                if($bConteudoTruncado) {
                                    $sResumoConteudo .= '…';
                                }
                                $sResumoConteudo = htmlspecialchars($sResumoConteudo, ENT_QUOTES, 'UTF-8');
                                $iPostId = (int) $oPost->getId();
                            ?>
                            <article
                                class="post-item mb-3 cursor-grab rounded-lg border border-white/5 bg-gray-800 px-3 py-4 text-sm text-gray-300 transition hover:border-indigo-400/30 hover:bg-gray-800/90 active:cursor-grabbing"
                                draggable="true"
                                data-post-id="<?php echo $iPostId; ?>"
                                data-card-id="<?php echo $iIdCard; ?>">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="break-words font-semibold text-white">
                                            <?php echo $sTituloPost; ?>
                                        </h3>
                                        <?php if($sResumoConteudo !== '') { ?>
                                            <p class="mt-2 whitespace-pre-wrap break-words text-xs leading-5 text-gray-400">
                                                <?php echo $sResumoConteudo; ?>
                                            </p>
                                        <?php } ?>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn-editar-post shrink-0 rounded-md p-1.5 text-gray-400 transition hover:bg-gray-700 hover:text-white"
                                        data-post-id="<?php echo $iPostId; ?>"
                                        aria-label="Editar post <?php echo $sTituloPost; ?>"
                                        title="Editar post">
                                        &#9998;
                                    </button>
                                </div>
                                <p class="mt-3 text-[11px] text-gray-500">Arraste para mover para outro card</p>
                            </article>
                        <?php } ?>
                    <?php } ?>
                </div>

                <footer class="border-t border-white/10 px-4 py-3">
                    <button type="button" class="btn-adicionar-post flex items-center gap-2 text-sm font-medium text-gray-300 hover:text-white" data-card-id="<?php echo $iIdCard; ?>">
                        <span class="text-xl leading-none">+</span>
                        <span>Adicionar um post</span>
                    </button>
                </footer>
            </section>
        <?php } ?>
    </div>
<?php } ?>
