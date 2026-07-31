<?php

    $consulta = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY id_equipe ASC;");

    if(isset($_SESSION["resultado"])){
?>
        <div class="alert alert-info" role="alert">
<?php
        if($_SESSION["resultado"] == "cadastrado"){
?>
            Equipe Cadastrada com Sucesso!
<?php
        }elseif($_SESSION["resultado"] == "editado"){
?>
            Equipe Editado com Sucesso!
<?php
        }elseif($_SESSION["resultado"] == "excluido"){
?>
            Equipe Cadastrada com Sucesso!
<?php 
        }elseif($_SESSION["resultado"] == "medalha"){
?>
            Medalha Adicionada com Sucesso!
<?php   
        }
?>
            <button type="button" class="close" data-dism="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>        
<?php
        unset($_SESSION["resultado"]);
    }
?>

    <div class="alert alert-success" role="alert">Listagem das Equipes</div>
    <div class="table-responsive" style="padding: 15px">
        <table class="table table-hover table-striped table-bordered" id="">
            <thead>
                <tr class="success">
                    <th>Equipe</th>
                    <th>Ouro</th>
                    <th>Prata</th>
                    <th>Bronze</th>
                    <th>Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
<?php 
                while($linha = $consulta->fetch()){
                    $id = $linha["id_equipe"];
                    $equipe = $linha["equipe"];
                    $ouro = $linha["ouro"];
                    $prata = $linha["prata"];
                    $bronze = $linha["bronze"];
                    $total = $ouro + $prata + $bronze;
                
?>
                    <tr>
                        <td><?php echo $equipe;?></td>
                        <td><?php echo $ouro;?> <a class="btn btn-default" title="Adicionar Ouro" href="?pagina=formQuadroMedalha&op=ouro&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></a></td>
                        <td><?php echo $prata;?> <a class="btn btn-default" title="Adicionar Prata" href="?pagina=formQuadroMedalha&op=prata&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></a></td>
                        <td><?php echo $bronze;?> <a class="btn btn-default" title="Aicionar Bronze" href="?pagina=formQuadroMedalha&op=bronze&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-plus" aria-hidden="true"></span></a></td>
                        <td><?php echo $total; ?></td>
                        <td>
                            <center>
                                <a class="btn btn-default" title="Editar Quadro Medalha" href="?pagina=formQuadroMedalha&op=editar&id=<?php echo encrypt($id, $codificador) ?>" role="button"><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span></a>
                                <?php if($_SESSION["perfil"] == 1){ ?> <a class="btn btn-default" title="Excluir Equipe" href="?pagina=formQuadroMedalha&op=excluir&id=<?php echo encrypt($id, $codificador) ?> " role="button"><span class="glyphicon glyphicon-remove"></span></a> <?php } ?>
                            </center>
                        </td>
                    </tr>
<?php
                }
?>
            </tbody>
        </table>
    </div>