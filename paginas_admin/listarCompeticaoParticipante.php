<style>    
    a{
  	    color: inherit;        
 	    text-decoration: none;
    }
</style>
<?php
    if(!isset($_GET['cat'])){
        $categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_competicao ORDER BY id_categoria_competicao");
        $categoria->execute();
?>
        <div class="alert alert-success" role="alert">Selecione uma Categoria</div>
        <div class="table-responsive" style="padding: 15px">
            <table class="table table-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th><center>Selecione uma categoria para Adicionar Participantes e Resultados</center></th>
                    </tr>
                </thead>
                <tbody>
<?php 
                while($linha = $categoria->fetch()){
                    $id_cat = $linha['id_categoria_competicao'];
                    $nome = $linha['categoria'];
?>
                    <tr>
                        <td><center><b><a href="admin.php?pagina=listarCompeticaoParticipante&cat=<?php echo encrypt($id_cat, $codificador); ?>" class="btn btn-lg w-100" style="width: 100%; height: 100%"><?php echo $nome; ?></b></center></td>
                    </tr>
<?php
                }
?>
                </tbody>
            </table>
        </div>
<?php
    }
    else if(isset($_GET['cat'])){
        $id_cat = filter_var(decrypt($_GET['cat'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $competicao = $pdo->prepare("SELECT c.id_competicao AS id, c.nome AS nome, cc.categoria AS categoria, m.tipo_disputa AS tipo, m.nome AS modalidade FROM momento_esportivo.competicao c INNER JOIN momento_esportivo.categoria_competicao cc ON c.id_categoria_competicao = cc.id_categoria_competicao INNER JOIN momento_esportivo.modalidade m ON c.id_modalidade = m.id_modalidade WHERE cc.id_categoria_competicao = :id_cat ORDER BY id_competicao ASC");
        $competicao->bindParam(":id_cat", $id_cat);
        $competicao->execute();

        if (isset($_SESSION['resultado'])) {
?>
		    <div class="alert alert-info" role="alert">
<?php 	    if ($_SESSION['resultado'] == "cadastrado") { ?>
			    Participante  Cadastrado com Sucesso
<?php 	    } else if ($_SESSION['resultado'] == "editado") { ?>
			    Participante Editado com Sucesso
<?php 	    } else if ($_SESSION['resultado'] == "excluido") { ?>
			    Participante Excluído com Sucesso
<?php 	    } else if ($_SESSION['resultado'] == "resultado") { ?>
			    Resultado da Competição Informado com Sucesso
<?php 	    } ?>
			    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
  				    <span aria-hidden="true">&times;</span>
			    </button>
		    </div>
<?php 
	        unset($_SESSION['resultado']);
        }
        if (isset($_SESSION['erro'])){
?>
            <div class="alert alert-danger" role="alert">
                <?php echo $_SESSION['erro']; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
<?php
            unset($_SESSION['erro']);
        }
?>
        <div class="alert alert-success" role="alert">Listagem dos Participantes de cada Competição</div>
<?php

        while ($tabela = $competicao->fetch()){
            $id_comp = $tabela['id'];
            $nome = $tabela['nome'];
            $categoria = $tabela['categoria'];
            $tipo = $tabela['tipo'];
            $modalidade = $tabela['modalidade'];
            
?>
                <div class="table-responsive" style="padding: 15px;">
                    <table class="table table-hover table-striped table-bordered" id="">
                        <thead>
                            <tr class="success">
                                <th colspan="4">Participantes do(a) <?php echo $nome; ?> de <?php echo $categoria . "(" . $modalidade . ")"; ?></th>
                            </tr>
                            <tr>
                                <td style="width: 100px;"><?php if($tipo != 1){echo "Vencedor";} else {echo "Colocação";} ?></td>
                                <td>Participante</td>
                                <td>Resultado</td>
                                <td style="width: 130px;">Ações</td>
                            </tr>
                        </thead>
                        <tbody>
<?php 
                $count=0;
                $participantes = $pdo->prepare("SELECT cp.id_competicao_participante AS id_cp, cp.resultado AS resultado, cp.colocacao AS colocacao, cp.medalha AS medalha, e.equipe AS equipe, c.nome AS competidor FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.equipes e ON cp.id_equipe = e.id_equipe LEFT JOIN momento_esportivo.competidor c ON cp.id_competidor = c.id_competidor WHERE cp.id_competicao = :id_comp ORDER BY cp.colocacao ASC, cp.resultado DESC");
                $participantes->bindParam(":id_comp", $id_comp);
                $participantes->execute();

                while($linha = $participantes->fetch()){
                    $id_cp = $linha['id_cp'];
                    $resultado = $linha['resultado'];
                    $colocacao = $linha['colocacao'];
                    $medalha = $linha['medalha'];
                    $competidor = $linha['competidor'] == null ? "" : $linha['competidor'];
                    $count++;

                    if($competidor == ""){
                        $participante_equipe =  $linha['equipe'];
                    } else {
                        $participante_equipe = $competidor . "(" . $linha['equipe'] . ")";
                    }
?>
                            <tr>
                                <td><center><?php if ($tipo == 1){echo $colocacao;} elseif($colocacao == 1){echo "X";} ?></center></td>
                                <td><b><?php echo $participante_equipe; ?></b></td>
                                <td><?php echo $resultado; ?></td>
                                <td>
                                    <center>
<?php
                                        if($tipo ==1){
?>
                                        <a class="btn btn-default" title="Editar Cadastro" href="?pagina=formCompeticaoParticipante&op=editar&id=<?php echo encrypt($id_cp, $codificador) ?>&cat=<?php echo encrypt($id_cat, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
<?php 
                                        }
?>
                                        <a class="btn btn-default" title="Excluir Cadastro" href="?pagina=formCompeticaoParticipante&op=excluir&id=<?php echo encrypt($id_cp, $codificador) ?>&cat=<?php echo encrypt($id_cat, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a>
                                    </center>
                                </td>
                            </tr>
<?php
                }
                if($tipo == 1 || ($tipo != 1 && $count < 2)){
?>
                            <tr>
                                <td colspan="3">Incluir Novos Participantes nesta disputa:</td>
                                <td>
                                    <center>
                                        <a class="btn btn-default" title="Incluir Cadastro" href="?pagina=formCompeticaoParticipante&op=novo&id=<?php echo encrypt($id_comp, $codificador) ?>&cat=<?php echo encrypt($id_cat, $codificador) ?>" role="button"><span class="glyphicon glyphicon-plus"></span></a>
                                    </center>
                                </td>
                            </tr>
<?php
                }
                if($tipo != 1 && $count == 2){
    ?>
                            <tr>
                                <td colspan="3"><b>Informar Resultado desta disputa:</b></td>
                                <td>
                                    <center>
                                        <a class="btn btn-default" title="Informar Resultado" href="?pagina=formCompeticaoParticipante&op=<?php if($tipo == 2){echo "resultado_ind";} else {echo "resultado_eq";} ?>&id=<?php echo encrypt($id_comp, $codificador) ?>&cat=<?php echo encrypt($id_cat, $codificador) ?> " role="button"><span class="glyphicon glyphicon-plus"></span></a>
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
    }
?> 