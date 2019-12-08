<div class="modal fade" id="confirm<?php echo $Agendamentos['ID']; ?>" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-body">
            <p>Tem certeza que deseja excluir este agendamento?</p>
      </div>
      <div class="modal-footer">
        <a href="funcoes/excluir_agendamento.php?Agendamento=<?php echo $Agendamentos['ID']; ?>" type="button" class="btn btn-danger" id="delete">Apagar Registo</a>
            <button type="button" data-dismiss="modal" class="btn btn-default">Cancelar</button>
      </div>
    </div>
  </div>
</div>