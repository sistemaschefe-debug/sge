<?php
    $cat_info = $pdo->query("SELECT * FROM momento_esportivo.categoria_informativo ORDER BY id_cat_info ASC");

    if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Informativo Cadastrado com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Informativo Editado com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Informativo Excluído com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
	    unset($_SESSION['resultado']);
    } 
?>

<div class="alert alert-success" role="alert">Listagem dos Informativos Cadastrados</div>
<?php 
    while($tabela = $cat_info->fetch()){
        $id_cat_info = $tabela['id_cat_info'];
        $categoria = $tabela['categoria'];
        $observacao = $tabela['observacao'];
?>
        <div class="table-responsive" style="padding: 15px;">
            <table class="table table-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th colspan="3"><center><?php echo $categoria; ?></center></th>
                    </tr>
                    <tr>
                        <th>Observação:</th>
                        <th colspan="2"><center><?php echo $observacao ?></center></th>
                    </tr>
                    <tr>
                        <th>Titulo</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
<?php 
        $informativo = $pdo->prepare("SELECT * FROM momento_esportivo.informativo WHERE id_cat_info = :id_cat_info ORDER BY id_info ASC");
        $informativo->bindParam(":id_cat_info", $id_cat_info);
        $informativo->execute();
        while($linha = $informativo->fetch()){
            $id_info = $linha['id_info'];
            $titulo = $linha['titulo'];
            $descricao = $linha['descricao'];
?>
            <tr>
                <td><?php echo $titulo; ?></td>
                <td><?php echo $descricao ?></td>
                <td>
                    <center>
                        <a class="btn btn-default" title="Editar Informativo" href="?pagina=formInformativo&op=editar&id=<?php echo encrypt($id_info, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a> 
						<a class="btn btn-default" title="Excluir Informativo" href="?pagina=formInformativo&op=excluir&id=<?php echo encrypt($id_info, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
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
    }
?>