<?php

require('../classes/conexao.php');

if(empty($_COOKIE['login'])){
    echo '<script>window.location.href="./login.php"</script>';
}

?>

<div class="bg-light border-right" id="sidebar-wrapper">
      <div class="sidebar-heading">
      <a href="./listaatendimentos.php" class="list-group-item list-group-item-action bg-light">Lista de Pacientes</a>
      </div>
      <div class="list-group list-group-flush">
        <ul class="nav navbar-nav side-nav">
          <li>
            <a href="#" class="list-group-item bg-light" data-toggle="collapse" data-target="#submenu-1">Fichas</a>
              <ul id="submenu-1" class="collapse list-group-item list-group-item-action bg-light">
                  <li><a href="#">Ficha Clínica</a></li>
                  <li><a data-toggle="tab" href="#FichaClinica">Receituário</a></li>
                  <li><a href="#">Ficha de Internação</a></li>
                  <li><a href="#">Ficha Cirúrgica</a></li>
                  <li><a href="#">Alta Médica</a></li>
              </ul>
          </li>
          <li>
            <a href="#" class="list-group-item list-group-item-action bg-light" data-toggle="collapse" data-target="#submenu-2">Prescrições</a>              
              <ul id="submenu-2" class="collapse">
                  <li><a href="#">Prescrição</a></li>
              </ul>
          </li>
        </ul>
        <a data-toggle="tab" href="#Fichas" class="list-group-item list-group-item-action bg-light">Fichas</a>
        <a data-toggle="tab" href="#Prescricoes" class="list-group-item list-group-item-action bg-light">Prescrições</a>
        <a data-toggle="tab" href="#Documentos" class="list-group-item list-group-item-action bg-light">Documentos</a>

      </div>
</div>

