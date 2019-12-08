<div class="modal fade" id="atenderconfirm<?php echo $Agendamentos['ID']; ?>" role="dialog">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-body">
            <p>Deseja iniciar o atendimento deste paciente?</p>
      </div>
      <div class="modal-footer">
        <a href="funcoes/inserir_atendimento.php?Agendamento=<?php echo $Agendamentos['ID']; ?>" type="button" class="btn btn-primary" id="delete">Registrar Atendimento</a>
            <button type="button" data-dismiss="modal" class="btn btn-default">Cancelar</button>
      </div>
    </div>
  </div>
</div>