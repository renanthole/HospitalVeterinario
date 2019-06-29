<!DOCTYPE html>
<html lang="pt-br">

<head>

  <meta charset="utf-8">
  <title>Atendimento</title>
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/simple-sidebar.css" rel="stylesheet">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
</head>

<body>

  <div class="d-flex" id="wrapper">

    <?php
        require('./menulateral.php');
    ?>
    
    <div id="page-content-wrapper">

        <?php
            require('./cabecalho.php');
        ?>

      <div class="container-fluid">
      <?php
        $IDAtendimento = $_GET['Atendimento'];
        $AtendimentoSQL = $conexao->query(
          "SELECT a.*,
           n.ID AS IDAnimal, n.Nome AS NomeAnimal, n.Sexo AS SexoAnimal,
           c.ID AS IDCliente, c.Nome AS NomeCliente, c.DataNascimento AS DataNascimentoCliente,
           c.Celular AS CelularCliente, c.Telefone AS TelefoneCliente, c.Email AS EmailCliente,
           c.CPF AS CPFCliente, c.RG AS RGCliente, c.CEP AS CEPCliente, c.Rua AS RuaCliente,
           c.Bairro AS BairroCliente, c.Numero AS NumeroCliente, c.Cidade AS CidadeCliente,
           c.Estado AS EstadoCliente,
           u.Nome AS NomeUsuario,
           t.Nome AS NomeAtendimento
          FROM atendimentos a
          INNER JOIN animais n ON n.ID = a.IDAnimal
          INNER JOIN clientes c ON c.ID = n.IDClientes
          INNER JOIN usuarios u ON u.ID = a.IDMedico
          INNER JOIN tipoatendimento t ON t.ID = a.IDTipoAtendimento
          WHERE a.ID = '$IDAtendimento'
          ");

      while($Atendimento = mysqli_fetch_array($AtendimentoSQL)){
      
        $IDAnimal = $Atendimento['IDAnimal'];

        $DataNascimentoCliente = date('d/m/Y', strtotime($Atendimento['DataNascimentoCliente']));

        if($Atendimento['SexoAnimal'] == 1){
          $SexoAnimal = 'Macho';
        }else{
          $SexoAnimal = 'Fêmea';
        }

        echo '
        <div class="row">
          <div class="col">
            <a href="#myModal" data-toggle="modal"><h3><strong>'.$Atendimento['NomeAnimal'].'</strong></h3></a>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <a href="#myModal" data-toggle="modal"><h4><small class="text-muted">
            Prontuário: '.$Atendimento['IDAnimal'].',
            '.$Atendimento['NomeAnimal'].', 
            '.$SexoAnimal.' - 
            Cliente: '.$Atendimento['NomeCliente'].' - 
            '.$Atendimento['CelularCliente'].'
            '.$Atendimento['TelefoneCliente'].'
            </small></h4></a>
          </div>
        </div>
        ';

        require('./modalatendimento.php');
      }
  ?>
      </div>
    </div>
    <!-- /#page-content-wrapper -->

  </div>
  <!-- /#wrapper -->

  <!--<script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>-->

  <script>
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
  </script>

</body>

</html>
