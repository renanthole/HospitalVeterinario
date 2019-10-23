<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <?php require('../classes/conexao.php');
          if(empty($_COOKIE['login'])){
            echo '<script>window.location.href="../login.php"</script>';
          }else{
            $Usuario = $_COOKIE['login'];
            $AcessoSQL = $conexao->query(
              "SELECT * FROM usuarios u
               INNER JOIN funcionarios f ON f.ID = u.IDFuncionario
               INNER JOIN tipofuncionarios tf ON tf.ID = f.IDTipoFuncionarios
               WHERE (tf.cadastroclientes = 0
               AND tf.cadastroanimais = 0
               AND tf.cadastrotabelas = 0
               AND tf.relatorioscadastro = 0)
              ");
              $Acesso = mysqli_fetch_assoc($AcessoSQL);
  
              if(mysqli_num_rows($AcessoSQL)>=1){
                if($Acesso['Usuario'] == $Usuario){
                  echo '<script>alert("Você não tem acesso a este módulo");window.location.href="../index.php"</script>';
                }
              }else{
                echo '';
              }
          }
  ?>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
  <script
    src="https://code.jquery.com/jquery-3.2.1.min.js"
    integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
    crossorigin="anonymous">
  </script>
  <script src="../js/consultacep.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.11/jquery.mask.min.js"></script>
  <script type="text/javascript">
    $("#telefone").mask("(00) 0000-0000");
    $("#celular").mask("(00) 00000-0000");
    $('#cpf').mask("000.000.000-00");
  </script>
  <script type="text/javascript" src="../js/jquery-1.4.2.js"></script>
  <script type='text/javascript' src="../js/jquery.autocomplete.js"></script>
  <script type='text/javascript' src="../js/completeraca.js"></script>
  <script type='text/javascript' src="../js/autocompletes.js"></script>
  <script type='text/javascript' src="../js/completefornecedor.js"></script>
  <script type='text/javascript' src="../js/completefuncionario.js"></script>
  <link rel="stylesheet" type="text/css" href="../js/jquery.autocomplete.css" />
  <script language="JavaScript" type="text/javascript" src="../js/MascaraValidacao.js"></script>

  <title>SysVet Sistemas</title>


<nav class="navbar navbar-default">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <div class="navbar-header" id="navbarSupportedContent">
        <ul class="nav navbar-nav">
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Cadastros
            </a>
            <ul class="dropdown-menu">
              <li><a href="./cadastrocliente.php">Cadastrar Cliente</a></li>
              <li><a href="./cadastroanimal.php">Cadastrar Animais</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="./cadastrofuncionario.php">Cadastrar Funcionários</a></li>
              <li><a href="./cadastrousuario.php">Cadastrar Usuários</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Tabelas
            </a>
            <ul class="dropdown-menu">
              <li><a href="./agendas.php">Agendas</a></li>
              <li><a href="./doencas.php">Doenças</a></li>
              <li><a href="./especies.php">Espécies</a></li>
              <li><a href="./exames.php">Exames</a></li>
              <li><a href="./fornecedores.php">Fornecedores</a></li>
              <li><a href="./horariosagendas.php">Horários de Agendas</a></li>
              <li><a href="./laboratorios.php">Laboratorios</a></li>
              <li><a href="./medicamentos.php">Medicamentos</a></li>
              <li><a href="./perfilfuncionario.php">Perfil de Usuários</a></li>
              <li><a href="./produtos.php">Produtos</a></li>
              <li><a href="./racas.php">Raças</a></li>
              <li><a href="./vacinas.php">Vacinas</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              Relatórios
            </a>
            <ul class="dropdown-menu">
              <li><a href="./cadastrocliente.php">Animais por Clientes</a></li>
              <li><a href="./cadastroanimal.php">Clientes</a></li>
            </ul>
          </li>
        </ul>
      </div>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="./">Inicio</a></li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
            Módulos
          </a>
          <ul class="dropdown-menu">
            <li><a href="../atendimentos/">Atendimento</a></li>
            <li><a href=".">Cadastro</a></li>
            <li><a href="./novoatendimento.php">Estoque</a></li>
            <li><a href="./novoatendimento.php">Financeiro</a></li>
          </ul>
        </li>
        <li><a href="../sair.php">Sair</a></li>
      </ul>
    </div>
  </div>
</nav>

</head>