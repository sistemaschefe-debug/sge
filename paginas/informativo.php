<?php
    $cat_info = $pdo->query("SELECT * FROM momento_esportivo.categoria_informativo ORDER BY id_cat_info ASC");
?>

<div class="alert alert-success" role="alert">Informações Úteis Sobre a Cidade e o Evento</div>
<?php 
    while($tabela = $cat_info->fetch()){
        $categoria = $tabela['categoria'];
        $observacao = $tabela['observacao'];
        $id_cat_info = $tabela['id_cat_info'];
?>
        <div class="table-responsive" style="padding: 15px;">
            <table class="table table-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th colspan="2"><center><?php echo $categoria;?></center></th>
                    </tr>
                    <tr>
                        <th>Observação:</th>
                        <th><center><?php echo $observacao; ?></center></th>
                    </tr>
                    <tr>
                        <th>Título</th>
                        <th>Descrição</th>
                    </tr>
                </thead>
                <tbody>
<?php 
        $informativo = $pdo->prepare("SELECT * FROM momento_esportivo.informativo WHERE id_cat_info = :id_cat_info ORDER BY id_info ASC");
        $informativo->bindParam(':id_cat_info', $id_cat_info);
        $informativo->execute();
        while($linha = $informativo->fetch()){
            $titulo = $linha['titulo'];
            $descricao = $linha['descricao'];
?>
                    <tr>
                        <td><?php echo $titulo; ?></td>
                        <td><?php echo $descricao; ?></td>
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
