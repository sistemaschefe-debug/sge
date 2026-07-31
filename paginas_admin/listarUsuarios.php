<?php
if($_SESSION['perfil'] == 2){
    header("location:../admin.php?pagina=listarCalendario");
}elseif($_SESSION['perfil'] == 3){
    header("location:../admin.php?pagina=listarCompeticao");
}	
$consulta = $pdo->query("SELECT * FROM momento_esportivo.usuarios ORDER BY id_usuario ASC");
	
if (isset($_SESSION['resultado'])) {
?>
<div class="alert alert-info" role="alert">
<?php if ($_SESSION['resultado'] == "cadastrado") { ?>
Usuário Cadastrado com Sucesso
<?php } else if ($_SESSION['resultado'] == "editado") { ?>
Usuário Editado com Sucesso
<?php } else if ($_SESSION['resultado'] == "excluido") { ?>
Usuário Excluído com Sucesso
<?php } ?><button type="button" class="close" data-dismiss="alert" aria-label="Close">
  <span aria-hidden="true">&times;</span>
</button></div>
<?php 
unset($_SESSION['resultado']);
} ?>
<div class="alert alert-success" role="alert">Listagem de Usuários Cadastrados</div>
<div class="table-responsive" style="padding: 15px">
<table class="table table-hover table-striped table-bordered" id="">
				<thead>
					<tr class="success">
						<th>Nome</th>
						<th>Login</th>
						<th>Perfil</th>
						<th>Ações</th>
					</tr>
					
				</thead>
				<tbody>
<?php

while ($linha = $consulta->fetch()) {	
$id = $linha['id_usuario'];
$usuario = $linha['nome'];
$login = $linha['usuario'];
$perfil = $linha['perfil'];
switch($perfil){
	case 1:
		$perfil="Administrador";
		break;
	case 2:
		$perfil="Comunicação Social";
		break;
	case 3:
		$perfil="Seção de Educação Física";
		break;
}
?>

					<tr>
						<td><?php echo $usuario; ?></td>
						<td><?php echo $login; ?></td>
						<td><?php echo $perfil; ?></td>
						<td><center><?php if ($id != 1) { ?> 
										<a class="btn btn-default" title="Editar Cadastro" href="?pagina=formUsuario&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                                    <?php } ?>
									<a class="btn btn-default" title="Editar Senha" href="?pagina=formUsuario&op=editar_senha&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-lock" aria-hidden="true"></span></a>
                                    <?php if ($id != 1) { ?>
                                        <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formUsuario&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
                                    <?php } ?>
                                </center></td>
                                                            
					</tr>
					

					
<?php } ?>
</tbody>
</table>
</div>