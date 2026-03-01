<dialog id="meuModal">
  <form method="POST" action="../php/excluir_despesa.php" class="modal-content">
       <h3 id="nome_despesa">Despesa</h3>
    <p>Tem certeza que deseja excluir?</p>


    <input type="hidden" name="id_despesa" id="id_despesa_input">
    <input type="hidden" name="mes" id="mes" value="<?= $mes ?>">
    <input type="hidden" name="ano" id="ano" value="<?= $ano ?>">
    
     <div class="modal-buttons">
      <button type="submit" class="btn-confirm">Excluir</button>
      <button type="button" class="btn-close close-modal">Cancelar</button>
    </div>
  </form>
</dialog>