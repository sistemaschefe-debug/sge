<?php
    $consulta = $pdo->query("SELECT * FROM momento_esportivo.categoria_informativo ORDER BY id_cat_info ASC");

    if(isset($_SESSION['resultado'])){
?>
        <div class="alert alert-info" role="alert">
<?php 
            if($_SESSION['resultado'] == "cadastrado"){
?>
                Categoria do Informativo Cadastrada com Sucesso!
<?php
            } elseif($_SESSION['resultado'] == "editado"){
?>
                Categoria do Informativo Editada com Sucesso!
<?php
            } elseif($_SESSION['resultado'] == "excluido"){
?>
                Categoria do Informativo Excluída com Sucesso!
<?php
            }
?>
            <button type="button" class="close" data-dism="alert" aria-label="close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
<?php
        unset($_SESSION['resultado']);
    }
?>

    <div class="alert alert-success" role="alert">Listagem de Categorias de Informativos Cadastradas</div>
    <div class="table-responsive" style="padding: 15px">
        <table class="table table-hover table-striped table-bordered" id="">
            <thead>
                <tr class="success">
                    <th>Categoria</th>
                    <th>Observação</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
<?php 
                while($linha = $consulta->fetch()){
                    $id = $linha['id_cat_info'];
                    $categoria = $linha['categoria'];
                    $observacao = $linha['observacao'];
?>
                    <tr>
                        <td><?php echo $categoria; ?></td>
                        <td><?php echo $observacao; ?></td>
                        <td>
                            <center>
                                <a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCategoriaInformativo&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                                <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCategoriaInformativo&op=excluir&id=<?php echo encrypt($id, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a>
                            </center>
                        </td>
                    </tr>

<?php
                }
?>
            </tbody>
        </table>
    </div>