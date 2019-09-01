<?php require('./cabecalho.php'); ?>
<body>
<div class="container-fluid">
  <h1 class="mt-4">Doenças</h1>
  <a href="./cadastroDoenca.php">Cadastrar Doença</a>
  <?php
    $DoencasSQL = $conexao->query("SELECT * FROM Doencas") or die("
    <div class='alert alert-danger' role='alert'>
        Erro de conexão com o banco de dados!
    </div>");
    echo '
    <table class="table">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
          </tr>
        </thead>
        <tbody>';
    while($Doencas = mysqli_fetch_array($DoencasSQL)){
      echo '
      <tr>
        <th scope="row">'.$Doencas['ID'].'</th>
        <td>'.$Doencas['Nome'].'</td>
      </tr>';
    }
    echo '
        </tbody>
    </table>
    ';
  ?>
</div>
</body>
</html>