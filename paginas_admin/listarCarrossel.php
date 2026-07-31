<?php
	
$consulta = $pdo->query("SELECT * FROM momento_esportivo.carrossel order by id_carrossel DESC;");
	
if (isset($_SESSION['resultado'])) {
?>
<div class="alert alert-info" role="alert">
<?php if ($_SESSION['resultado'] == "cadastrado") { ?>
Banner Cadastrado com Sucesso
<?php } else if ($_SESSION['resultado'] == "editado") { ?>
Banner Editado com Sucesso
<?php } else if ($_SESSION['resultado'] == "excluido") { ?>
Banner Excluído com Sucesso
<?php } ?><button type="button" class="close" data-dismiss="alert" aria-label="Close">
  <span aria-hidden="true">&times;</span>
</button></div>
<?php 
unset($_SESSION['resultado']);
} ?>
<div class="alert alert-success" role="alert">Listagem de Banners Cadastrados</div>
<div class="table-responsive" style="padding: 15px">
<table class="table table-hover table-striped table-bordered" id="">
				<thead>
					<tr class="success">
						<th>Imagem</th>
						<th>Título</th>
						<th>Descrição</th>
                        <th>Ações</th>
					</tr>
					
				</thead>
				<tbody>
<?php

while ($linha = $consulta->fetch()) {
	$id = $linha['id_carrossel'];
	$foto = $linha['imagem_carrossel'];
	$titulo = $linha['titulo'];
	$descricao = $linha['descricao'];

?>

					<tr>
						<td><img src="<?php echo $foto; ?>" class="img-responsive img-thumbnail" width="200"></td>
						<td><?php echo $titulo; ?></td>
						<td><?php echo $descricao; ?></td>
                        <td>
							<center>
								<a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCarrossel&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a> 
								<a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCarrossel&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
							</center>
						</td>
<?php } ?>
					</tr>

</tbody>
</table>
</div>