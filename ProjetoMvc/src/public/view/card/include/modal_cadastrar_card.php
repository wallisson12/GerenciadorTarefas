<?php
  /** @var Usuario $oUsuario */
?>
<div id="modal_form_cadastrar_card" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 hidden">
  <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
    <div class="mb-5 flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-800">Cadastrar Card</h2>
      <button type="button" id="fechar_modal_cadastrar_card" class="text-2xl text-gray-500 hover:text-gray-800" aria-label="Fechar modal">
        &times;
      </button>
    </div>

    <!-- Formulário de cadastro do card -->
    <form id="form_cadastrar_card" action="/card/cadastrar" method="post">
      <input type="hidden" name="cadastrarCard" value="1">
      <input type="hidden" name="usuario_id" value="<?php echo $oUsuario->getId(); ?>">

      <label for="titulo" class="mb-2 block font-medium text-gray-700">Título do Card:</label>
      <input type="text" id="titulo" name="titulo" class="mb-5 w-full rounded border border-gray-300 p-2" required>

      <div class="flex justify-end gap-3">
        <button type="button" id="cancelar_modal_cadastrar_card" class="rounded bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300">
          Cancelar
        </button>
        <button type="submit" class="rounded bg-gray-800 px-4 py-2 text-white hover:bg-gray-700">
          Cadastrar
        </button>
      </div>
    </form>
  </div>
</div>