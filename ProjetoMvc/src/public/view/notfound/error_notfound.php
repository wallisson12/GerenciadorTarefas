<?php
use src\Utils\CarregarViews\View;

    $oViewHead = new View("src/public/view/layouts/head.php");
    $oViewHead->adicionarDado('sTitulo', 'Página não encontrada');
    $oViewHead->render();

    $oView = new View("src/public/view/layouts/flash.php");
    $oView->render();
?>

<main class="flex min-h-screen items-center justify-center px-4 py-16">
    <section class="w-full max-w-xl overflow-hidden rounded-2xl border border-white/10 bg-gray-900 shadow-2xl">
        <header class="bg-gradient-to-br from-gray-800 via-gray-800 to-indigo-950 px-6 py-5 sm:px-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">Erro 404</p>
            <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Página não encontrada</h1>
        </header>

        <div class="px-6 py-8 sm:px-8">
            <p class="text-base leading-7 text-gray-300">
                A página que você está procurando não existe ou foi movida.
            </p>
            <a href="/home/index" class="mt-7 inline-flex rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-gray-900">
                Voltar para a página inicial
            </a>
        </div>
    </section>
</main>

<?php
    $oViewFooter = new View("src/public/view/layouts/footer.php");
    $oViewFooter->render();
?>
