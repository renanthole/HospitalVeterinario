<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>

<?php
  if(isset($_POST['CPF'])){
    $usuario = $_COOKIE['login'];
    $nome = $_POST['Nome'];
    $nascimento = $_POST['DataNascimento'];
    $celular = $_POST['Celular'];
    $telefone = $_POST['Telefone'];
    $email = $_POST['Email'];
    $cpf = $_POST['CPF'];
    $rg = $_POST['RG'];
    $cep = $_POST['CEP'];
    $rua = $_POST['Rua'];
    $bairro = $_POST['Bairro'];
    $numero = $_POST['Numero'];
    $cidade = $_POST['Cidade'];
    $estado = $_POST['Estado'];
    $ConsultaSQL = $conexao->query("SELECT * FROM clientes WHERE CPF = '$cpf' OR RG = '$rg'");
    if(mysqli_num_rows($ConsultaSQL)>=1){
      echo '
      <div class="container-fluid">
          <div class="alert alert-danger" role="alert">
              Cliente já cadastrado!
          </div>
      </div>
      ';
    }else{
      $conexao->query(
      "INSERT INTO clientes
       (Nome, DataNascimento, Celular, Telefone, Email, CPF, RG, CEP, Rua, Bairro, Numero, Cidade, Estado, Ativo, DataCadastro, UsuarioCadastro)
       VALUES
       ('$nome', '$nascimento', '$celular', '$telefone', '$email', '$cpf', '$rg', '$cep', '$rua', '$bairro', '$numero', '$cidade', '$estado', 1, NOW(), '$usuario')");
       echo '
       <div class="container-fluid">
           <div class="alert alert-success" role="alert">
               Cliente Cadastrado!<a href="cadastroanimal.php?Cliente='.$cpf.'"> Deseja cadastrar os animais do cliente?</a>
           </div>
       </div>
       ';
    }
  }
?>
<body>
<div class="container-fluid">
  <h1 class="mt-4">Novo Cliente</h1>
  <div id="msgAjax1" class="text-danger"></div>
  <div id="msgAjax2" class="text-danger"></div>
  <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
    <div class="row">
      <div class="col-lg-6 mb-3">
        <label for="validationDefault01">Nome</label>
        <input type="text" class="form-control" name="Nome" id="validationDefault01" placeholder="Nome" required>
      </div>
      <div class="col-lg-3 mb-3">
        <label for="validationDefault01">CPF</label>
        <input type="text" class="form-control" name="CPF" id="CPFCliente" placeholder="CPF" required>
      </div>
      <div class="col-lg-3 mb-3">
        <label for="validationDefault02">RG</label>
        <input type="text" class="form-control" name="RG" id="RGCliente" placeholder="RG" required>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-2 mb-3">
        <label for="">Data de Nascimento</label>
        <input type="date" class="form-control" name="DataNascimento" required>
      </div>
      <div class="col-lg-3 mb-3">
        <label for="validationDefault01">Celular</label>
        <input type="text" class="form-control" name="Celular" id="celular" placeholder="Celular">
      </div>
      <div class="col-lg-3 mb-3">
        <label for="validationDefault02">Telefone</label>
        <input type="text" class="form-control" name="Telefone" id="telefone" placeholder="Telefone">
      </div>
      <div class="col-lg-4 mb-3">
        <label for="">Email</label>
        <input type="email" class="form-control" name="Email" placeholder="Email" required>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-2 mb-3">
        <label for="validationDefault05">CEP</label>
        <input type="text" class="form-control" name="CEP" id="cep" placeholder="CEP">
      </div>
      <div class="col-lg-4 mb-3">
        <label for="validationDefault03">Rua</label>
        <input type="text" class="form-control" name="Rua" id="rua" placeholder="Rua" required>
      </div>
      <div class="col-lg-4 mb-3">
        <label for="validationDefault03">Bairro</label>
        <input type="text" class="form-control" name="Bairro" id="bairro" placeholder="Bairro" required>
      </div>
      <div class="col-lg-2 mb-3">
        <label for="validationDefault03">Numero</label>
        <input type="text" class="form-control" name="Numero" id="validationDefault03" placeholder="Numero" required>
      </div>
      <div class="col-lg-4 mb-3">
        <label for="validationDefault03">Cidade</label>
        <input type="text" class="form-control" name="Cidade" id="cidade" placeholder="Cidade" required>
      </div>
      <div class="col-lg-1 mb-3">
        <label for="validationDefault04">Estado</label>
        <input type="text" class="form-control" name="Estado" id="uf" placeholder="Estado" required>
      </div>
    </div>
    <br />
    <button class="btn btn-primary" type="submit">Cadastrar Cliente <i class="glyphicon glyphicon-floppy-disk"></i></button>
    <a href="./" class="btn btn-default">Cancelar</a>
  </form>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <script language="javascript">
    var CPFCliente = $('#CPFCliente');
    CPFCliente.blur(function(){
      $.ajax({
        url: 'verificacliente.php',
        type: 'POST',
        data:{'CPF' : CPFCliente.val()},
        success: function(data){
          console.log(data);
          data = $.parseJSON(data);
          $('#msgAjax1').text(data.CPF);
        }
      })
    });
    var RGCliente = $('#RGCliente');
        RGCliente.blur(function(){
      $.ajax({
        url: 'verificacliente.php',
        type: 'POST',
        data:{'RG' : RGCliente.val()},
        success: function(data){
          console.log(data);
          data = $.parseJSON(data);
          $('#msgAjax2').text(data.RG);
        }
      })
    });
  </script>
</div>
<?php require('rodape.php'); ?>
