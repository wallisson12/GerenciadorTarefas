<?php
    use src\Utils\CarregarViews\View;

    /** 
     *  @var Usuario $oUsuario
     *  @var array $aEstatisticasUsuario
     */

    $oViewHead = new View("src/public/view/layouts/head.php");
    $oViewHead->adicionarDado('sTitulo','Meu Perfil');
    $oViewHead->render();

    $oViewNav = new View("src/public/view/layouts/nav.php");
    $oViewNav->render();

    $sNomeUsuario = htmlspecialchars($oUsuario->getNomeUsuario(), ENT_QUOTES, 'UTF-8');
?>

<main class="mx-auto max-w-7xl px-4 pb-12 pt-28 sm:px-6 lg:px-8">
    <section class=" mt-8 relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-gray-800 via-gray-800 to-indigo-950 p-6 shadow-xl sm:p-8">
        <div class="absolute -right-16 -top-20 h-56 w-56 rounded-full bg-indigo-500/10 blur-3xl" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center">
            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-indigo-500/20 text-indigo-200 ring-1 ring-indigo-300/20" aria-hidden="true">
                <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.67 0-5.2-.58-7.5-1.65Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-sm font-medium text-indigo-200">Bem-vindo(a) de volta</p>
                <h2 class="mt-1 break-words text-2xl font-bold text-white sm:text-3xl">
                    <?php echo $sNomeUsuario; ?>
                </h2>
                <p class="mt-2 text-sm text-gray-300">Este é o resumo da sua atividade na plataforma.</p>
            </div>
            <div class="sm:ml-auto">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/20 bg-emerald-400/10 px-3 py-1.5 text-xs font-semibold text-emerald-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Perfil ativo
                </span>
            </div>
        </div>
    </section>

    <section class="mt-10" aria-labelledby="estatisticas-titulo">
        <div class="mb-5">
            <h2 id="estatisticas-titulo" class="text-xl font-bold text-white">Sua atividade</h2>
            <p class="mt-1 text-sm text-gray-400">Indicadores da sua utilização do TaskyFlow.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article class="rounded-xl border border-white/10 bg-gray-800/80 p-5 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">Cards criados</p>
                        <p class="mt-4 text-4xl font-bold text-white"><?php echo $aEstatisticasUsuario['quantidade_cards']; ?></p>
                    </div>
                    <div class="rounded-lg bg-indigo-500/15 p-3 text-indigo-300" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3.75" y="4.75" width="16.5" height="14.5" rx="2" />
                            <path stroke-linecap="round" d="M8 9h8M8 12.5h5" />
                        </svg>
                    </div>
                </div>
            </article>

            <article class="rounded-xl border border-white/10 bg-gray-800/80 p-5 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">Posts criados</p>
                        <p class="mt-4 text-4xl font-bold text-white"><?php echo $aEstatisticasUsuario['quantidade_posts']; ?></p>
                    </div>
                    <div class="rounded-lg bg-sky-500/15 p-3 text-sky-300" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6.75L19.5 9v9.75a1.5 1.5 0 0 1-1.5 1.5H7.5A1.5 1.5 0 0 1 6 18.75v-13.5a1.5 1.5 0 0 1 1.5-1.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 3.75V9h5.25M9 13h6M9 16.5h6" />
                        </svg>
                    </div>
                </div>
            </article>

            <article class="rounded-xl border border-white/10 bg-gray-800/80 p-5 shadow-lg sm:col-span-2 xl:col-span-1">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-300">Acessos ao sistema</p>
                        <p class="mt-4 text-4xl font-bold text-white"><?php echo $aEstatisticasUsuario['quantidade_acessos']; ?></p>
                    </div>
                    <div class="rounded-lg bg-amber-500/15 p-3 text-amber-300" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
            </article>
        </div>
    </section>
</main>

<?php
    $oViewFooter = new View("src/public/view/layouts/footer.php");
    $oViewFooter->render();
?>