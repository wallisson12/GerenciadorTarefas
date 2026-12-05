<?php
use src\Utils\CarregarViews\View;

	$oViewHead = new View("src/public/view/layouts/head.php");
	$oViewHead->adicionarDado('sTitulo','Home');
	$oViewHead->render();

	$oViewNav = new View("src/public/view/layouts/nav.php");
	$oViewNav->render();
?>

<div class="mt-24">

<?php
	$oViewMensagem = new View("src/public/view/layouts/flash.php");
	$oViewMensagem->render();
?>

	<header class="overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br from-gray-800 via-gray-800 to-indigo-950 shadow-xl">
		<div class=" mx-auto max-w-7xl py-6 px-4 ml-7">
			<legend class="text-white text-2xl font-bold tracking-tight">Dashboard</legend>
			<hr class="w-60">
		</div>
	</header>
</div>

<!-- Modal cadastrar card -->
<div id="modal_cadastrar_card"></div>

<!-- Modal editar card -->
<div id="modal_editar_card"></div>

<!-- Modal de cadastro do post -->
<div id="modal_cadastrar_post"></div>

<!-- Modal de edição do post -->
<div id="modal_editar_post"></div>


<div id="modal_confirmar_exclusao_card" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 px-4">
	<div class="w-full max-w-sm rounded-xl bg-gray-900 p-6 shadow-2xl ring-1 ring-white/10">
		<div class="mb-4 flex items-start gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-900/50 text-xl text-red-300">
				&#9888;
			</div>
			<div>
				<h2 class="text-lg font-bold text-white">Excluir card?</h2>
				<p class="mt-1 text-sm text-gray-400">
					Todos os posts associados a este card serão permanentemente excluídos.
				</p>
				<p class="mt-2 text-sm text-gray-400">
					Essa ação não poderá ser desfeita.
				</p>
			</div>
		</div>

		<p class="mb-6 rounded-lg bg-gray-800 px-3 py-2 text-sm text-gray-200">
			Card: <strong id="titulo_card_exclusao" class="break-words"></strong>
		</p>

		<div class="flex justify-end gap-3">
			<button type="button" id="cancelar_exclusao_card" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-gray-200 hover:bg-gray-600">
				Cancelar
			</button>
			<button type="button" id="confirmar_exclusao_card" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500">
				Excluir card
			</button>
		</div>
	</div>
</div>

<div id="modal_confirmar_exclusao_post" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/70 px-4" role="dialog" aria-modal="true" aria-labelledby="titulo_confirmar_exclusao_post">
	<div class="w-full max-w-sm rounded-xl bg-gray-900 p-6 shadow-2xl ring-1 ring-white/10">
		<div class="mb-4 flex items-start gap-3">
			<div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-900/50 text-xl text-red-300" aria-hidden="true">
				&#9888;
			</div>
			<div>
				<h2 id="titulo_confirmar_exclusao_post" class="text-lg font-bold text-white">Apagar post?</h2>
				<p class="mt-1 text-sm text-gray-400">
					Esta ação não poderá ser desfeita.
				</p>
			</div>
		</div>

		<p class="mb-6 rounded-lg bg-gray-800 px-3 py-2 text-sm text-gray-200">
			Post: <strong id="nome_post_exclusao" class="break-words"></strong>
		</p>

		<div class="flex justify-end gap-3">
			<button type="button" id="cancelar_exclusao_post" class="rounded-lg bg-gray-700 px-4 py-2 text-sm font-medium text-gray-200 hover:bg-gray-600">
				Cancelar
			</button>
			<button type="button" id="confirmar_exclusao_post" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500">
				Apagar post
			</button>
		</div>
	</div>
</div>

<div class="mt-10 ml-7">
	<button type="button" id="btnCadastrarCard" class="inline-flex items-center gap-3 bg-black/20 hover:bg-black/50 text-white font-bold py-4 px-16 rounded-full">
	  <span class="text-4xl leading-none">+</span>
	  <span>Adicionar Card</span>
	</button>
</div>


<!-- Dashboard do TaskFlow, é aqui que vai ter os cards e posts -->
<main id="lista_cards" class="mt-8 min-h-[26rem] overflow-x-auto px-7 pb-8">
	<div class="flex min-h-[24rem] items-center justify-center text-gray-300">
		<span>Carregando cards...</span>
	</div>
</main>


<?php 
	$oViewFooter = new View("src/public/view/layouts/footer.php");
	$aJsScripts = ['/src/public/view/home/js/Home.js'];
	$oViewFooter->adicionarDado('aJsScripts', $aJsScripts);
	$oViewFooter->render();
?>
