<style>
  .dataTables_length,
  .dataTables_filter,
  .dataTables_info,
  .dataTables_paginate {
    display: none !important;
  }
  #tabela th {
  background-image: none !important;
  }
  #tabela th::before,
  #tabela th::after {
    display: none !important;
    content: none !important;
  }
  a{
  	color: inherit;        
 	text-decoration: none;
  }
</style>
<?php
	if(!isset($_GET['cat'])){
		$consulta = $pdo->query("SELECT *  FROM momento_esportivo.categoria_competicao ORDER BY id_categoria_competicao ASC;");
		$consulta->execute();
?>
		<div class="alert alert-success" role="alert">Competições e Resultados</div>
		<div class="table-responsive" style="padding: 15px;">
			<table class="table table-hover table-striped table-bordered" id="tabela">
				<thead>
					<tr class="success">
						<th><center>Selecione uma Categoria para ver os Resultados</center></th>
					</tr>
				</thead>
				<tbody>

<?php
			while($linha = $consulta->fetch()){
				$id_cat = $linha['id_categoria_competicao'];
				$categoria = $linha['categoria'];
?>

				<tr>
					<td><center><b><a href="index.php?pagina=competicoes&cat=<?php echo encrypt($id_cat, $codificador); ?>" class="btn btn-lg w-100" style="width: 100%; heigth: 100%"><?php echo $categoria; ?></b></center></td>
				</tr>
				
<?php	} ?>

				</tbody>
			</table>
		</div>

<?php 
	} else if(isset($_GET['cat'])) {
		$id_cat = filter_var(decrypt($_GET['cat'],$codificador), FILTER_SANITIZE_NUMBER_INT);

		$categoria = $pdo->prepare("SELECT categoria FROM momento_esportivo.categoria_competicao WHERE id_categoria_competicao = :id_cat");
		$categoria->bindParam(":id_cat", $id_cat);
		$categoria->execute();
		$categoria = $categoria->fetch()['categoria'];
?>
		<div class="alert alert-success" role="alert">
			<center>
				Classificação de <b><?php echo $categoria ?></b>
			</center>
		</div>
<?php
		$modalidade_cons = $pdo->prepare("SELECT m.id_modalidade AS id_modalidade, m.nome AS modalidade, m.tipo_disputa AS tipo, c.id_competicao AS id_competicao, c.nome AS competicao FROM momento_esportivo.competicao c INNER JOIN momento_esportivo.modalidade m ON c.id_modalidade = m .id_modalidade WHERE c.id_categoria_competicao  = :id_cat  ORDER BY m.id_modalidade, c.id_competicao");
		$modalidade_cons->bindParam(":id_cat", $id_cat);
		$modalidade_cons->execute();

		$CompeticoesPorModalidade = [];

		while($linha = $modalidade_cons->fetch(PDO::FETCH_ASSOC)){
			$id_modalidade = $linha['id_modalidade'];

			if(!isset($CompeticoesPorModalidade[$id_modalidade])){
				$CompeticoesPorModalidade[$id_modalidade] = [
					'id_modalidade' => $linha['id_modalidade'],
					'modalidade' => $linha['modalidade'],
					'tipo' => $linha['tipo'],
					'competicoes' => []
				];
			}

			$CompeticoesPorModalidade[$id_modalidade]['competicoes'][] = [
				'id_competicao' => $linha['id_competicao'],
				'competicao' => $linha['competicao']
			];
		}

		foreach ($CompeticoesPorModalidade as $idModalidade => $grupo){
			$tipo = $grupo['tipo'];
			$modalidade = $grupo['modalidade'];
			$id_modalidade = $grupo['id_modalidade'];

			if ($tipo == 1){
				$id_competicao = $grupo['competicoes'][0]['id_competicao'];
				$competicao = $grupo['competicoes'][0]['competicao'];
?>
				<div class="table-responsive" style="padding: 15px;">
					<table class="table table-hover table-striped table-bordered" id="">
						<thead>
							<tr class="success">
								<th colspan="4">
									<center>
										Classificação da <?php echo $competicao . "(" . $modalidade . ") de " . $categoria;  ?>
									</center>
								</th>
							</tr>
							<tr>
								<td>Colocação</td>
								<td>Atleta(Equipe)</td>
								<td>Resultado</td>
								<td>Medalha</td>
							</tr>
						</thead>
						<tbody>
<?php 
				$participante_cons = $pdo->prepare("SELECT cp.colocacao AS colocacao, cd.nome AS atleta, eq.equipe AS equipe, cp.resultado AS resultado, cp.medalha AS medalha FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.competidor cd ON cp.id_competidor = cd.id_competidor INNER JOIN momento_esportivo.equipes eq ON cd.id_equipe = eq.id_equipe WHERE cp.id_competicao = :id_competicao ORDER BY cp.colocacao");
				$participante_cons->bindParam(":id_competicao", $id_competicao);
				$participante_cons->execute();

				while($linha = $participante_cons->fetch(PDO::FETCH_ASSOC)){
					$colocacao = $linha['colocacao'];
					$atleta = $linha['atleta'];
					$equipe = $linha['equipe'];
					$at_eq = $atleta . "(" . $equipe . ")";
					$resultado = $linha['resultado'];
					$medalha = $linha['medalha'];
					if($medalha == 1 ){$medalha = "Ouro";}
					elseif($medalha == 2 ){$medalha = "Prata";}
					elseif($medalha == 3 ){$medalha = "Bronze";}
?>
							<tr>
								<td><?php echo $colocacao; ?></td>
								<td><b><?php echo $at_eq; ?></b></td>
								<td><?php echo $resultado; ?></td>
								<td><?php echo $medalha; ?></td>
							</tr>
<?php
				}
?>
						</tbody>
					</table>
				</div>
<?php
			} else {
?>
				<div class="table-responsive" style="padding: 15px;">
					<table class="table table-hover table-striped table-bordered" id="">
						<thead>
							<tr class="success">
								<th colspan="4">
									<center>
										Classificação Geral de <b><?php echo $categoria; ?></b>(<?php echo $modalidade; ?>)
									</center>
								</th>
							</tr>
							<tr>
								<td>Colocação</td>
								<td><?php if($tipo == 2){echo "Atleta(Equipe)";} else {echo "Equipe";} ?></td>
								<td>Vitórias</td>
								<td>Medalha</td>
							</tr>
						</thead>
						<tbody>
<?php
				$geral_cons = $pdo->prepare("SELECT SUM(cp.colocacao) AS vitorias, cd.nome AS atleta, eq.equipe AS equipe FROM momento_esportivo.competicao co INNER JOIN momento_esportivo.modalidade m ON co.id_modalidade = m.id_modalidade INNER JOIN momento_esportivo.competicao_participante cp ON cp.id_competicao = co.id_competicao INNER JOIN momento_esportivo.equipes eq ON cp.id_equipe = eq.id_equipe LEFT JOIN momento_esportivo.competidor cd ON cp.id_competidor = cd.id_competidor WHERE co.id_categoria_competicao = :id_cat AND m.id_modalidade = :id_mod GROUP BY eq.equipe, eq.id_equipe, cd.id_competidor, cd.nome ORDER BY SUM(cp.colocacao) DESC NULLS LAST");
				$geral_cons->bindParam(":id_cat", $id_cat);
				$geral_cons->bindParam(":id_mod", $id_modalidade);
				$geral_cons->execute();

				$colocacao = 0;
				while($linha = $geral_cons->fetch(PDO::FETCH_ASSOC)){
					$colocacao = $colocacao + 1;
					$vitorias = $linha['vitorias'] === null ? "0" : $linha['vitorias'];
					$atleta = $linha['atleta'] === null ? "" : $linha['atleta'];
					$equipe = $linha['equipe'];
					if($atleta == ""){
						$participante = $equipe;
					} else {
						$participante = $atleta . "(" . $equipe . ")";
					}

					if($colocacao == 1){$medalha = "Ouro";}
					if($colocacao == 2){$medalha = "Prata";}
					if($colocacao == 3){$medalha = "Bronze";}
?>
							<tr>
								<td><?php echo $colocacao; ?></td>
								<td><b><?php echo $participante; ?></b></td>
								<td><?php echo $vitorias; ?></td>
								<td><?php echo $medalha; ?></td>
							</tr>
<?php
				}
?>
						</tbody>
					</table>
				</div>
<?php
			}
		}
	}
?>