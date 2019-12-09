<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista Urgencia</title>
    <script>
    $(document).ready(function($) {
      $(".table-row").click(function() {
          window.document.location = $(this).data("href");
      });
    });
    </script>
</head>
<body>

<table class="table table-hover">
  <thead>
    <tr>
      <th scope="col">Animal</th>
      <th scope="col">Cliente</th>
      <th scope="col">Médico</th>
      <th scope="col">Data</th>
    </tr>
  </thead>
  <tbody>
    <?php

        $AtendimentosUrgenciaSQL = $conexao->query(
            "SELECT a.ID AS ID, a.DataInicio AS DataInicio, n.Nome AS NomeAnimal, c.Nome AS NomeCliente, m.Nome AS NomeMedico 
            FROM atendimentos a
            INNER JOIN animais n ON n.ID = a.IDAnimal
            INNER JOIN clientes c ON c.ID = n.IDClientes
            INNER JOIN funcionarios m ON m.ID = a.IDMedico
            WHERE a.IDTipoAtendimento = 3 AND a.Ativo = 1
            ORDER BY a.DataInicio ASC
            ");

        while($AtendimentosUrgencia = mysqli_fetch_array($AtendimentosUrgenciaSQL)){
          $Data = date('d/m/Y', strtotime($AtendimentosUrgencia['DataInicio']));
          $Hora = date('H:i', strtotime($AtendimentosUrgencia['DataInicio']));
            echo '
            <tr class="table-row" data-href="./atendimento.php?Atendimento='.$AtendimentosUrgencia['ID'].'">
              <th scope="row">'.$AtendimentosUrgencia['NomeAnimal'].'</th>
              <td>'.$AtendimentosUrgencia['NomeCliente'].'</td>
              <td>'.$AtendimentosUrgencia['NomeMedico'].'</td>
              <td>'.$Data.' '.$Hora.'</td>
            </tr>';
        }

    ?>
  </tbody>
</table>
    
</body>
</html>