<?php
    $equipes = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY id_equipe ASC");

    if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Competidor Cadastrado com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Competidor Editado com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Competidor Excluído com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
	unset($_SESSION['resultado']);
} ?>

<div class="alert alert-success" role="alert">Listagem dos Competidores Cadastrados</div>

<?php 
    while($tabela = $equipes->fetch()){
        $id_equipe = $tabela['id_equipe'];
        $equipe = $tabela['equipe'];
?>
        <div class="table-responsive" style="padding: 15px">
            <table class="table table-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th colspan="2"><center><?php echo $equipe;?></center></th>
                    </tr>
                    <tr>
                        <th>Competidores</th>
                        <th class="text-center text-nowrap" style="width: 200px">Ações</th>
                    </tr>
                </thead>
                <tbody>
<?php 
        $competidores = $pdo->prepare("SELECT * FROM momento_esportivo.competidor WHERE id_equipe = :id_equipe ORDER BY id_competidor ASC");
        $competidores->bindParam(":id_equipe", $id_equipe);
        $competidores->execute();
        while ($linha = $competidores->fetch()){
            $id_competidor = $linha['id_competidor'];
            $nome = $linha['nome'];
?>
                    <tr>
                        <td><?php echo $nome; ?></td>
                        <td>
                            <center>
                                <a class="btn btn-default" title="Editar Competidor" href="?pagina=formCompetidor&op=editar&id=<?php echo encrypt($id_competidor, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a> 
								<a class="btn btn-default" title="Excluir Competidor" href="?pagina=formCompetidor&op=excluir&id=<?php echo encrypt($id_competidor, $codificador) ?>" role="button"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></a>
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