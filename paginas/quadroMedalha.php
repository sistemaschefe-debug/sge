<?php

    $consulta = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY ouro DESC, prata DESC, bronze DESC;");

?>
    <div class="alert alert-success" role="alert">Classificação da Competição</div>
    <div class="table-responsive" style="padding: 15px">
        <table class="table table-hover table-striped table-bordered" id="">
            <thead>
                <tr class="success">
                    <th>Equipe</th>
                    <th>Ouro</th>
                    <th>Prata</th>
                    <th>Bronze</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
<?php 
                while($linha = $consulta->fetch()){
                    $equipe = $linha["equipe"];
                    $ouro = $linha["ouro"];
                    $prata = $linha["prata"];
                    $bronze = $linha["bronze"];
                    $total = $ouro + $prata + $bronze;
                
?>
                    <tr>
                        <td><?php echo $equipe;?></td>
                        <td><?php echo $ouro;?> </td>
                        <td><?php echo $prata;?> </td>
                        <td><?php echo $bronze;?> </td>
                        <td><?php echo $total; ?></td>
                    </tr>
<?php
                }
?>
            </tbody>
        </table>
    </div>