<?php
    $modalidade = $pdo->query("SELECT * FROM momento_esportivo.modalidade ORDER BY id_modalidade ASC");

    if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Modalidade  Cadastrada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Modalidade Editada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Modalidade Excluída com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
	    unset($_SESSION['resultado']);
    } 
?>

<div class="alert alert-success" role="alert">Listagem das Modalidades Cadastradas</div>
<div class="table-responsive" style="padding: 15px;">
    <table class="table table-hover table-striped table-bordered" id="">
        <thead>
            <tr class="success">
                <th>Modalidade</th>
                <th>Tipo de Disputa</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
<?php 
            while($linha = $modalidade->fetch()){
                $id_modalidade = $linha['id_modalidade'];
                $nome = $linha['nome'];
                $tipo_disputa = $linha['tipo_disputa'];
?>
            <tr>
                <td><b><?php echo $nome; ?></b></td>
                <td>
<?php 
                    if($tipo_disputa == 1){
                        echo "Individual Classificatória";
                    } elseif($tipo_disputa == 2){
                        echo "Confronto Individual";
                    } else {
                        echo "Confronto Equipes";
                    }
?>
                </td>
                <td>
                    <center>
                        <a class="btn btn-default" title="Editar Cadastro" href="?pagina=formModalidade&op=editar&id=<?php echo encrypt($id_modalidade, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                        <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formModalidade&op=excluir&id=<?php echo encrypt($id_modalidade, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a>
                    </center>
                </td>
            </tr>
<?php
            }
?>
        </tbody>
    </table>
</div>