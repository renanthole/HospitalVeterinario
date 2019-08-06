<div class="form-row">
    <div class="col-md-2 mb-4">
        <label for="">ID:</label>
        <input type="text" class="form-control" name="IDItem" id="" readonly>
    </div>
    <div class="col-md-8 mb-4">
        <label for="">Prescrever:</label>
        <input type="text" class="form-control" name="NomeItem" id="inputPrescricao">
    </div>
    <button type="submit" class="btn btn-info">Enviar</button>
</div>
<form action="#" method="POST">
    <div class="form-row">
    <table class="table table-hover">
        <tbody>
            <tr>
              <th scope="row">Medicamentos</th>
              <?php
                echo '<td></td>';
              ?>
            </tr>
            <tr>
              <th scope="row">Exames</th>
              <td></td>
            </tr>
            <tr>
              <th scope="row">Dietas</th>
              <td></td>
            </tr>
        </tbody>
    </table>
    </div>
</form>