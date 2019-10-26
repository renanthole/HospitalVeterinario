<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>
<div class="container-fluid">
  <h1 class="mt-4">Produtos</h1>
  <a href="./cadastroprodutos.php">Novo Produto</a>
  <?php
      $ProdutosSQL = $conexao->query("SELECT * FROM produtos") or die("
      <div class='alert alert-danger' role='alert'>
          Erro de conexão com o banco de dados!
      </div>");
      echo '
      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Custo</th>
              <th scope="col">Preço Venda</th>
            </tr>
          </thead>
          <tbody>';
          while($Produtos = mysqli_fetch_array($ProdutosSQL)){
      echo '
            <tr>
              <th scope="row">'.$Produtos['ID'].'</th>
              <td>'.$Produtos['Nome'].'</td>
              <td>'.$Produtos['Custo'].' R$</td>
              <td>'.$Produtos['PrecoVenda'].' R$</td>
            </tr>';
          }
      echo '
          </tbody>
      </table>
      ';
  ?>
</div>
<?php require('./rodape.php'); ?>

