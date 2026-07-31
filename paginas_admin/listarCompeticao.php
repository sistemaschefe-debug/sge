<?php
    $competicao = $pdo->query("SELECT c.id_competicao AS id,c.nome AS nome, cc.categoria AS categoria,m.nome AS modalidade FROM momento_esportivo.competicao c INNER JOIN momento_esportivo.categoria_competicao cc ON cc.id_categoria_competicao = c.id_categoria_competicao INNER JOIN momento_esportivo.modalidade m on m.id_modalidade = c.id_modalidade ORDER BY c.id_competicao ASC");
    
    if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Competição  Cadastrada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Competição Editada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Competição Excluída com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
	    unset($_SESSION['resultado']);
    } 
?>

<div class="alert alert-success" role="alert">Listagem das Competições Cadastradas</div>
<div class="table-responsive" style="padding: 15px;">
    <table class="table table-hover table-striped table-bordered" id="">
        <thead>
            <tr class="success">
                <th>Competição</th>
                <th>Categoria</th>
                <th>Modalidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
<?php 
            while($tabela = $competicao->fetch()){
                $id = $tabela['id'];
                $nome = $tabela['nome'];
                $categoria = $tabela['categoria'];
                $modalidade = $tabela['modalidade'];
?>
            <tr>
                <td><b><?php echo $nome; ?></b></td>
                <td><?php echo $categoria; ?></td>
                <td><?php echo $modalidade ?></td>
                <td>
                    <center>
                        <a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCompeticao&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                        <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCompeticao&op=excluir&id=<?php echo encrypt($id, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a>
                    </center>
                </td>
            </tr>
<?php
            }
?>
        </tbody>
    </table>
</div>