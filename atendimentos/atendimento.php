<?php require('./cabecalho.php'); ?>
<body>
<div class="container-fluid" style="margin-top: 8%">
  <div class="row">

    <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
      <div class="col-lg-2 mb-2">
        <a href="./listaatendimentos.php" class="list-group-item list-group-item-action bg-light">Lista de Pacientes</a>
      </div>
      <div class="row">
        <ul class="nav nav-tabs nav-justified">
          <li><a data-toggle="tab" href="#Fichas" class="list-group-item list-group-item-action bg-light">Fichas</a></li>
          <li><a data-toggle="tab" href="#Prescricoes" class="list-group-item list-group-item-action bg-light">Prescrições</a></li>
          <li><a data-toggle="tab" href="#Documentos" class="list-group-item list-group-item-action bg-light">Documentos</a></li>
        </ul>
        <br />
        <div class="tab-content">
          <div id="Fichas" class="tab-pane in active">
              <?php require("fichas.php");?>
          </div>
          <div id="Prescricoes" class="tab-pane">
            <?php require("prescricoes.php");?>
          </div>
          <div id="Documentos" class="tab-pane">
            <?php require("documentos.php");?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <!--<script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>-->

  <!-- BLOCO IMPORTANTE PARA CORRIGIR ERROS DE CONFLITO DE JQUERY -->
  <!--<script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
  <script type='text/javascript' src="../js/completemotivoalta.js"></script>
  <script type='text/javascript' src="../js/completeprescricao.js"></script>-->
</body>
</html>
