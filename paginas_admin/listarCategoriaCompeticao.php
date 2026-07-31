<?php
    $cat_comp = $pdo->query("SELECT * FROM momento_esportivo.categoria_competicao ORDER BY id_categoria_competicao ASC");
    
    if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Categoria  Cadastrada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Categoria Editada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Categoria Excluída com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
	    unset($_SESSION['resultado']);
    } 
?>

<div class="alert alert-success" role="alert">Listagem das Categorias de Competição Cadastradas</div>
<div class="table-responsive" style="padding: 15px;">
    <table class="table table-hover table-striped table-bordered" id="">
        <thead>
            <tr class="success">
                <th>Categoria</th>
                <th>Descricao</th>
                <th class="text-center text-nowrap" style="width: 150px">Ações</th>
            </tr>
        </thead>
        <tbody>
<?php 
            while($tabela = $cat_comp->fetch()){
                $id_cat_comp = $tabela['id_categoria_competicao'];
                $categoria = $tabela['categoria'];
                $descricao = $tabela['descricao'];
?>
            <tr>
                <td><b><?php echo $categoria; ?></b></td>
                <td><?php echo $descricao; ?></td>
                <td>
                    <center>
                        <a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCategoriaCompeticao&op=editar&id=<?php echo encrypt($id_cat_comp, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                        <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCategoriaCompeticao&op=excluir&id=<?php echo encrypt($id_cat_comp, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a>
                    </center>
                </td>
            </tr>
<?php
    }
?>
        </tbody>
    </table>
</div>
<?php 
while($tabela = $cat_comp->fetch()){
    $id_cat_comp = $tabela['id_categoria_competicao'];
    $categoria = $tabela['categoria'];
    $descricao = $tabela['descricao'];
?>
<?php
    }
?>