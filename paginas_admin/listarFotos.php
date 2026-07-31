<?php
	if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 
		if ($_SESSION['resultado'] == "cadastrado") { 
?>
			Foto Cadastrada com Sucesso
<?php 
		} else if ($_SESSION['resultado'] == "editado") { 
?>
			Foto Editada com Sucesso
<?php 
		} else if ($_SESSION['resultado'] == "excluido") {
?>
			Foto Excluída com Sucesso
<?php
		}
?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
		unset($_SESSION['resultado']);
	}
?>						

<div class="alert alert-success" role="alert">Listagem de Fotos Cadastradas</div>
<div class="table-responsive" style="padding: 15px">
	<table class="table table-hover table-striped table-bordered" id="">
		<thead>
			<tr class="success">
				<th>Imagem</th>
				<th>Título</th>
				<th>Ações</th>
			</tr>
		</thead>
		<tbody>

<?php
	$consulta = $pdo->query("SELECT * FROM momento_esportivo.fotos ORDER BY id_foto ASC");
	while($linha = $consulta->fetch(PDO::FETCH_ASSOC)) {
		$id = $linha['id_foto'];
		$foto = $linha['foto'];
		$titulo = $linha['titulo'];
?>

			<tr>
				<td><img class="img img-thumbnail" width="100" height="100" src="<?php echo $foto ?>"></td>
				<td><?php echo $titulo; ?></td>
				<td>
					<center>
						<a class="btn btn-default" title="Editar Foto" href="?pagina=formFoto&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a> 
						<a class="btn btn-default" title="Excluir Foto" href="?pagina=formFoto&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
					</center>
				</td>
			</tr>
		
<?php 
	} 
?>
		</tbody>
	</table>
</div>
