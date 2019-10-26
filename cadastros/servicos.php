<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Serviços</h1>
  <a href="./cadastroservicos.php">Novo Serviço</a>
  <?php
    $ServicosSQL = $conexao->query("SELECT * FROM servicos") or die("
    <div class='alert alert-danger' role='alert'>
        Erro de conexão com o banco de dados!
    </div>");
    echo '
    <table class="table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Intervalo</th>
            <th scope="col">Nº de Doses</th>
          </tr>
        </thead>
        <tbody>';
        while($Servicos = mysqli_fetch_array($ServicosSQL)){
          echo '
          <tr>
            <th scope="row">'.$Servicos['ID'].'</th>
            <td>'.$Servicos['Nome'].'</td>
            <td>'.$Servicos['IntervaloDoses'].' '.$Servicos['TipoIntervaloServicos'].'</td>
            <td>'.$Servicos['NumeroDoses'].'</td>
          </tr>';
        }
    echo '
        </tbody>
    </table>
    ';
  ?>
</div>
<?php require('./rodape.php'); ?>

