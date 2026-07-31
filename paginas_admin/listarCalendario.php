<?php
	if (isset($_SESSION['resultado'])) {
?>
		<div class="alert alert-info" role="alert">
<?php 	if ($_SESSION['resultado'] == "cadastrado") { ?>
			Entrada do Calendário Cadastrada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "editado") { ?>
			Entrada do Calendário Editada com Sucesso
<?php 	} else if ($_SESSION['resultado'] == "excluido") { ?>
			Entrada do Calendário Excluída com Sucesso
<?php 	} ?>
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				<span aria-hidden="true">&times;</span>
			</button>
		</div>
<?php 
		unset($_SESSION['resultado']);
	}

	if($_GET['cal'] == "ev"){
	
		$consulta = $pdo->query("SELECT * FROM momento_esportivo.calendario WHERE flag = 1 ORDER BY data ASC, hora ASC");
?>	
		

		<div class="alert alert-success" role="alert">Listagem dos Eventos Cadastrados</div>
		<div class="table-responsive" style="padding: 15px">
		<table class="table table-hover table-striped table-bordered" id="">
			<thead>
				<tr class="success">
					<th>Data</th>
					<th>Horário</th>
					<th>Evento</th>
					<th>Local</th>
					<th>Ações</th>
				</tr>
			</thead>
			<tbody>
<?php

		while ($linha = $consulta->fetch()) {	
			$id = $linha['id_calendario'];
			$evento = $linha['evento'];
			$data = $linha['data'];
			$hora = date('H:i', strtotime($linha['hora']));
			$local = $linha['local'];

			$formatador_data = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
			$data = $formatador_data->format(strtotime($data));
?>
				<tr>
					<td><?php echo $data; ?></td>
					<td><?php echo $hora; ?></td>
					<td><?php echo $evento; ?></td>
					<td><?php echo $local; ?></td>
					<td>
						<center>
							<a class="btn btn-default" title="Editar Evento" href="?pagina=formCalendario&cal=ev&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button">
								<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
							</a> 
							<a class="btn btn-default" title="Excluir Evento" href="?pagina=formCalendario&cal=ev&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button">
								<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
							</a>
						</center>
					</td>
				</tr>					
<?php 	} ?>
			</tbody>
		</table>
	</div>
<?php 	
	} 
	elseif($_GET['cal']){
		$consulta = $pdo->query("SELECT * FROM momento_esportivo.calendario WHERE flag = 2 ORDER BY data ASC, hora ASC");
?>	
		

		<div class="alert alert-success" role="alert">Listagem das Premiações Cadastradas</div>
		<div class="table-responsive" style="padding: 15px">
		<table class="table table-hover table-striped table-bordered" id="">
			<thead>
				<tr class="success">
					<th>Data</th>
					<th>Horário</th>
					<th>Evento</th>
					<th>Observações</th>
					<th>Local</th>
					<th>Ações</th>
				</tr>
			</thead>
			<tbody>
<?php

		while ($linha = $consulta->fetch()) {	
			$id = $linha['id_calendario'];
			$evento = $linha['evento'];
			$data = $linha['data'];
			$hora = date('H:i', strtotime($linha['hora']));
			$obs = $linha['obs'];
			$local = $linha['local'];

			$formatador_data = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
			$data = $formatador_data->format(strtotime($data));
?>
				<tr>
					<td><?php echo $data; ?></td>
					<td><?php echo $hora; ?></td>
					<td><?php echo $evento; ?></td>
					<td><?php echo $obs; ?></td>
					<td><?php echo $local; ?></td>
					<td>
						<center>
							<a class="btn btn-default" title="Editar Evento" href="?pagina=formCalendario&cal=pr&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button">
								<span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
							</a> 
							<a class="btn btn-default" title="Excluir Evento" href="?pagina=formCalendario&cal=pr&op=excluir&id=<?php echo encrypt($id, $codificador) ?>" role="button">
								<span class="glyphicon glyphicon-remove" aria-hidden="true"></span>
							</a>
						</center>
					</td>
				</tr>					
<?php 	} ?>
			</tbody>
		</table>
	</div>
<?php 	
	}
?>