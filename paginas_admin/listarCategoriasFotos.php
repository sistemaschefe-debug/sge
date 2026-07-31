<?php
	
$consulta = $pdo->query("SELECT * FROM momento_esportivo.categoria_fotos order by id_categoria_foto ASC;");
	
if (isset($_SESSION['resultado'])) {
?>
<div class="alert alert-info" role="alert">
<?php if ($_SESSION['resultado'] == "cadastrado") { ?>
Categoria de Foto Cadastrada com Sucesso
<?php } else if ($_SESSION['resultado'] == "editado") { ?>
Categoria de Foto Editada com Sucesso
<?php } else if ($_SESSION['resultado'] == "excluido") { ?>
Categoria de Foto Excluída com Sucesso
<?php } ?><button type="button" class="close" data-dismiss="alert" aria-label="Close">
  <span aria-hidden="true">&times;</span>
</button></div>
<?php 
unset($_SESSION['resultado']);
} ?>
<div class="alert alert-success" role="alert">Listagem de Categorias de Fotos Cadastradas</div>
<div class="table-responsive" style="padding: 15px">
<table class="table table-hover table-striped table-bordered" id="">
				<thead>
					<tr class="success">
						<th>Título</th>
                        <th>Ações</th>
					</tr>
				</thead>
				<tbody>
<?php
while ($linha = $consulta->fetch()) {	
$id = $linha['id_categoria_foto'];
$titulo = $linha['titulo_categoria_foto'];
?>

					<tr>
						<td><?php echo $titulo; ?></td>
						<td><center><a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCategoriaFoto&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a> 
									<a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCategoriaFoto&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a></center>
						</td>									
					</tr>					
<?php } ?>
</tbody>
</table>
</div>