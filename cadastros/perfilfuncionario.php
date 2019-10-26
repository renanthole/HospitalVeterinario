<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Perfis</h1>
  <a href="./cadastroperfilfuncionario.php">Novo Perfil</a>
  <?php
      $tipofuncionariosSQL = $conexao->query("SELECT * FROM tipofuncionarios") or die("
      <div class='alert alert-danger' role='alert'>
          Erro de conexão com o banco de dados!
      </div>");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Ativo</th>
              <th scope="col">Opções</th>
            </tr>
          </thead>
          <tbody>';
          while($tipofuncionarios = mysqli_fetch_array($tipofuncionariosSQL)){
            echo '
            <tr>
              <th scope="row">'.$tipofuncionarios['ID'].'</th>
              <td>'.$tipofuncionarios['Nome'].'</td>
              <td>'.$tipofuncionarios['Ativo'].'</td>
              <td><a href="./cadastroperfilfuncionario.php?Altera='.$tipofuncionarios['Nome'].'&&ID='.$tipofuncionarios['ID'].'">Alterar</a> | <a href="./cadastroperfilfuncionario.php?Excluir='.$tipofuncionarios['Ativo'].'">Excluir</a></td>
            </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>

