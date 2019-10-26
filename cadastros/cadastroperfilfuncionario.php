<?php require('./cabecalho.php'); ?>
<?php require('./menulateral.php'); ?>

<?php
    if(isset($_POST['Nome'])){
        $nome = $_POST['Nome'];
        $agendamentos = $_POST['Agendamentos'];
        $atendimentos = $_POST['Atendimentos'];
        $listaatendimentos = $_POST['ListaAtendimentos'];
        $relatoriosatendimento = $_POST['RelatoriosAtendimento'];
        $cadastrocliente = $_POST['CadastroClientes'];
        $cadastroanimal = $_POST['CadastroAnimais'];
        $tabelas = $_POST['Tabelas'];
        $relatorioscadastro = $_POST['RelatoriosCadastro'];
        if($_POST['ID'] != NULL){
            $ID = $_POST['ID'];
            $conexao->query("UPDATE `tipofuncionarios` SET `Nome`='$nome' WHERE ID = '$ID'");
        
            echo '
            <div class="container">
                <div class="alert alert-success" role="alert">
                    Alterado com sucesso!
                </div>
            </div>
            ';
        }else{
        
            $Verifica = $conexao->query("SELECT * FROM tipofuncionarios WHERE Nome = '$nome'");
        
            if(mysqli_num_rows($Verifica)>=1){
                echo '
                <div class="container">
                    <div class="alert alert-danger" role="alert">
                        Perfil já cadastrado!
                    </div>
                </div>
                ';
            }else{
                $conexao->query("INSERT INTO tipofuncionarios 
                (Nome, agendamentos, atendimentos, listaatendimentos, relatoriosatendimento, cadastroclientes, cadastroanimais, cadastrotabelas, relatorioscadastro, Ativo)
                VALUES 
                ('$nome', '$agendamentos', '$atendimentos', '$listaatendimentos', '$relatoriosatendimento', '$cadastrocliente', '$cadastroanimal', '$tabelas', '$relatorioscadastro', 1)") or die("Ops, algo deu errado.");
                echo '
                <div class="container">
                    <div class="alert alert-success" role="alert">
                        Salvo com sucesso!
                    </div>
                </div>
                ';
            }
        }
    }
?>
<div class="container-fluid">
    <h1 class="mt-4">Novo Perfil</h1>
    <form action="#" method="POST">
        <div class="row">
            <div class="col-md-6 mb-4">
                <label for="">Nome:</label>
                <input type="text" name="Nome" class="form-control" placeholder="" value="<?php echo isset($_GET['Altera']) == NULL ? "" : $_GET['Altera']?>">
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <label>Módulos: </label>
                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingOne">
                          <h4 class="panel-title">
                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                Atendimentos
                            </a>
                          </h4>
                        </div>
                        <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                            <div class="panel-body">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="Agendamentos" id="" value="1"> 
                                        Agendamentos
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="Atendimentos" id="" value="1"> 
                                        Atendimentos
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="ListaAtendimentos" id="" value="1"> 
                                        Lista de Atendimentos
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="RelatoriosAtendimento" id="" value="1"> 
                                        Relatórios
                                    </label>
                                </div>
                            </div><!-- End Panel-body -->
                        </div><!-- End collapseOney -->
                    </div><!-- End panel panel-default -->
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingTwo">
                          <h4 class="panel-title">
                            <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              Cadastro
                            </a>
                          </h4>
                        </div>
                        <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                            <div class="panel-body">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="CadastroClientes" id="" value="1"> 
                                        Cadastro de Clientes
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="CadastroAnimais" id="" value="1"> 
                                        Cadastro de Animais
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="Tabelas" id="" value="1"> 
                                        Tabelas
                                    </label>
                                </div>
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="RelatoriosCadastro" id="" value="1"> 
                                        Relatórios
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Panel Group -->
            </div>
        </div>
        <br />
        <button class="btn btn-primary">Cadastro <i class="glyphicon glyphicon-floppy-disk"></i></button>
        <a href="./perfilfuncionario.php" class="btn btn-secondary">Cancelar</a>
        <div class="invisible">
            <label for="">ID:</label>
            <input type="text" name="ID" id="invisible" class="form-control" placeholder="" value="<?php echo isset($_GET['ID']) == NULL ? "" : $_GET['ID']?>">
        </div>
    </form>
</div>
<?php require('./rodape.php'); ?>
