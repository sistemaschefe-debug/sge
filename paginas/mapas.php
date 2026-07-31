<?php

    $consulta = $pdo->query("SELECT * FROM momento_esportivo.mapas ORDER BY id_mapa ASC");

?>

<div class="alert alert-success" role="alert"><b>Mapas e Locais de Eventos</b></div>

<div align="center">
<?php
    while ($linha = $consulta->fetch(PDO::FETCH_ASSOC)){
        $mapa = $linha['mapa'];
        $titulo = $linha['titulo'];
?>
        <div class="row m-0">
            <div class="col-12 p-0">
                <h3><b><?php echo $titulo; ?></b></h3>
            </div>
        </div>

        <div class="container-fluid p-0 text-center">
            <img src="<?php echo $mapa; ?>" class="img-responsive d-block mx-auto">
         </div>

<?php
    }
?>
</div>