<?php
  /** @var Card $oCard */
?>
<div id="modal_form_editar_card" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60">
	<div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
		<div class="mb-5 flex items-center justify-between">
			<h2 class="text-xl font-bold text-gray-800">Editar Card</h2>
			<button type="button" id="fechar_modal_editar_card" class="text-2xl text-gray-500 hover:text-gray-800" aria-label="Fechar modal">
				&times;
			</button>
		</div>

		<form id="form_editar_card" action="/card/atualizar" method="post">
			<input type="hidden" name="usuario_id" value="<?php echo $oCard->getUsuarioId(); ?>">
			<input type="hidden" id="editar_card_id" name="id" value="<?php echo $oCard->getId(); ?>">

			<label for="editar_card_titulo" class="mb-2 block font-medium text-gray-700">Título do Card:</label>
			<input type="text" id="editar_card_titulo" name="titulo" value="<?php echo htmlspecialchars($oCard->getTitulo(), ENT_QUOTES, 'UTF-8');  ?>" class="mb-5 w-full rounded border border-gray-300 p-2" required maxlength="255">

			<div class="flex justify-end gap-3">
				<button type="button" id="cancelar_modal_editar_card" class="rounded bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300">
					Cancelar
				</button>
				<button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">
					Salvar alterações
				</button>
			</div>
		</form>
	</div>
</div>