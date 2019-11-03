<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
  <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <?php

      if(isset($_POST['IDCliente'])){ 
        $usuario = $_COOKIE['login'];
        $idcliente = $_POST['IDCliente'];
        $especie = $_POST['Especie'];
        $nome = $_POST['Nome'];
        $pelagem = $_POST['Pelagem'];
        $datanascimento = $_POST['DataNascimento'];
        $porte = $_POST['Porte'];
        $raca = $_POST['IDRaca'];
        $peso = $_POST['Peso'];
        $sexo = $_POST['Sexo'];
        $castrado = $_POST['Castrado']; 
        $CPFCliente = $_POST['CPFCliente'];
        $conexao->query("INSERT INTO animais 
        (IDClientes, IDEspecies, IDRacas, IDPortes, Nome, Pelagem, DataNascimento, Peso, Sexo, Castrado, Obito, DataCadastro, UsuarioCadastro, Ativo)
        VALUES
        ('$idcliente', '$especie', '$raca', '$porte', '$nome', '$pelagem', '$datanascimento', '$peso', '$sexo', '$castrado', 0, NOW(), '$usuario', 1)");  
        echo '
        <div class="container">
            <div class="alert alert-success" role="alert">
                Salvo com sucesso! <a href="cadastroanimal.php?Cliente='.$CPFCliente.'"> Deseja cadastrar outro animal?</a>
            </div>
        </div>
        ';  
      }
    ?>
<div class="container-fluid">
  <h1 class="mt-4">Cadastrar Animal</h1>
  
  <form action="#" method="POST">
    <h4 class="mt-4">Dados do Cliente</h4>
    <?php
      if(isset($_GET['Cliente'])){
        $CPF = $_GET['Cliente'];
        $CPFCliente = mysqli_fetch_assoc($conexao->query("SELECT * FROM clientes WHERE CPF = '$CPF'"));

      echo '
        <div class="row">
            <div class="col-lg-2">
              <label for="">ID:</label>
              <input type="text" id="disabledInput" name="IDCliente" class="form-control" value="'.$CPFCliente['ID'].'" readonly required>
            </div>
            <div class="col-lg-6">
              <label for="">Nome:</label>
              <input type="text" name="NomeCliente" id="inputNome" class="form-control" value="'.$CPFCliente['Nome'].'">
            </div>
            <div class="col-lg-4">
              <label for="">CPF:</label>
              <input type="text" name="CPFCliente" class="form-control" id="inputCPF" value="'.$CPFCliente['CPF'].'">
            </div>
        </div>';
      }else{
        ?>
        <div class="row">
            <div class="col-lg-2">
              <label for="">ID:</label>
              <input type="text" id="IDCliente" name="IDCliente" class="form-control" readonly required>
            </div>
            <div class="col-lg-6">
              <label for="">Nome:</label>
              <div class="input-group">
                <input type="text" name="NomeCliente" id="NomeCliente" class="form-control">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="glyphicon glyphicon-search"></i></button>
                </span>
              </div>
            </div>
            <div class="col-lg-4">
              <label for="">CPF:</label>
              <input type="text" name="CPFCliente" class="form-control" id="CPFCliente">
            </div>
        </div>
        <?php
        require('modals/modalconsultacliente.php');
      }
    ?>
    <hr>
    <h4 class="mt-4">Dados do Animal</h4>
    <div class="row">
      <div class="col-lg-4">
        <label for="">Nome:</label>
        <input type="text" class="form-control" name="Nome" id="" placeholder="" required>
      </div>
      <div class="col-lg-2">
        <label for="">Data de Nascimento:</label>
        <input type="date" class="form-control" name="DataNascimento" required>
      </div>
      <div class="col-lg-4">
        <label for="">Pelagem:</label>
        <input type="text" class="form-control" name="Pelagem" required>
      </div>
      <div class="col-lg-2">
        <label for="">Porte:</label>
        <select name="Porte" class="form-control" id="">
          <?php
          $PorteSQL = $conexao->query("SELECT * FROM portes");
          while($Porte = mysqli_fetch_array($PorteSQL)){
            echo '<option value="'.$Porte['ID'].'">'.$Porte['Nome'].'</option>';
          }
          ?>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-2">
          <label for="">Código:</label>
          <input type="text" name="Especie" id="IDEspecie" class="form-control" require>
      </div>
      <div class="col-lg-4">
        <label for="">Espécie:</label>
        <div class="input-group">
          <input type="text" name="NomeEspecie" id="NomeEspecie" class="form-control">
          <span class="input-group-btn">
            <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalEspecie-lg"><i class="glyphicon glyphicon-search"></i></button>
          </span>
        </div> 
        <?php require('modals/modalespecie.php'); ?>         
      </div>
      <div class="col-lg-2">
        <label for="">Código:</label>
        <input type="text" class="form-control" name="IDRaca" id="IDRaca" placeholder="" required>
      </div>
      <div class="col-lg-4">
        <label for="validationDefault02">Raça:</label>
        <div class="input-group">
          <input type="text" name="NomeRaca" id="NomeRaca" class="form-control">
          <span class="input-group-btn">
            <button class="btn btn-default" type="button" data-toggle="modal" data-target=".bs-example-modalRaca-lg"><i class="glyphicon glyphicon-search"></i></button>
          </span>
        </div> 
        <?php require('modals/modalraca.php'); ?>  
      </div>
    </div>
    <div class="row">
        <div class="col-lg-2">
        <label for="">Sexo:</label>
        <select name="Sexo" id="" class="form-control">
              <option value="0">Fêmea</option>
              <option value="1">Macho</option>
          </select>
      </div>
      <div class="col-lg-2">
          <label for="">Castrado:</label>
          <select name="Castrado" id="" class="form-control">
              <option value="0">Não</option>
              <option value="1">Sim</option>
          </select>
      </div>
      <div class="col-lg-2">
        <label for="">Peso:</label>
        <input type="text" class="form-control" name="Peso" required>
      </div>
    </div>
    <button class="btn btn-primary" type="submit">Cadastrar Animal <i class="glyphicon glyphicon-floppy-disk"></i></button>
    <a href="./" class="btn btn-default">Cancelar</a>
  </form>
</div>
<?php require('./rodape.php'); ?>
  <script src="../vendor/datatables/jquery.dataTables.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.js"></script>
  <script src="../js/demo/datatables-demo.js"></script>
