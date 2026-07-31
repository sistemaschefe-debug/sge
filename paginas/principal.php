<style>
    .banner-caption {
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 80px;
        padding: 12px 20px;
        background: rgba(0, 0, 0, 0.65);
        color: #fff;
        text-align: left;
    }

    .banner-caption h3 {
        margin: 0 0 5px 0;
        font-size: 20px;
        font-weight: bold;
    }

    .banner-caption p {
        margin: 0;
        font-size: 14px;
    }
</style>

<?php
$sobre = $pdo->query("SELECT * FROM momento_esportivo.sobre WHERE id_sobre = 1");
$linha_sobre = $sobre->fetch();
$id_sobre = $linha_sobre['id_sobre'];
$texto_sobre = $linha_sobre['sobre'];
$icone_sobre = $linha_sobre['logo'];
?>



<div class="row pad-botm">
    <div class="col-md-12">
        <h4 class="header-line">DESTAQUES</h4>
    </div>

</div>


<div class="row">

    <div class="col-md-8 col-sm-8 col-xs-12">
        <div id="carousel-example" class="carousel slide slide-bdr carousel-fade" data-ride="carousel" >
    
            <!--INDICATORS-->
            <ol class="carousel-indicators">
                <?php
                $cont = 0;
                $consulta_carrossel = $pdo->query("Select * from momento_esportivo.carrossel ORDER BY id_carrossel ASC");
                while ($linha_carrossel = $consulta_carrossel->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                    <li data-target="#carousel-example" data-slide-to="<?php echo $cont ?>" <?php if ($cont == 0) { ?> class="active" <?php } ?>></li>
                    <?php
                    $cont = $cont + 1;
                }
                ?>
            </ol>
            
            <div class="carousel-inner">
                <?php
                $cont2 = 0;
                $consulta_carrossel2 = $pdo->query("Select * from momento_esportivo.carrossel ORDER BY id_carrossel DESC");
                while ($linha_carrossel2 = $consulta_carrossel2->fetch(PDO::FETCH_ASSOC)) {
                    
                    $imagem = $linha_carrossel2['imagem_carrossel'];
                    $titulo = $linha_carrossel2['titulo'];
                    $descricao = $linha_carrossel2['descricao'];

                    ?>
                    <div <?php if ($cont2 == 0) { ?> class="item active" <?php } else { ?> class="item" <?php } ?>>
                        <img src="<?php echo $imagem; ?>" alt="">
                        <div class="carousel-caption banner-caption">
                            <h3><?php echo $titulo; ?></h3>
                            <p><?php echo $descricao; ?></p>
                        </div>                           
                    </div>
                <?php 
                $cont2 = $cont2 + 1;
                } ?>        
            </div>
            
            <!--PREVIUS-NEXT BUTTONS-->
            <a class="left carousel-control" href="#carousel-example" data-slide="prev">
                <span class="glyphicon glyphicon-chevron-left"></span>
            </a>
            <a class="right carousel-control" href="#carousel-example" data-slide="next">
                <span class="glyphicon glyphicon-chevron-right"></span>
            </a>
        </div>
    </div>

    <div class="col-md-4 col-sm-4 col-xs-12" >
        <div class="alert alert-info text-center">
            <h3>SOBRE O EVENTO</h3> 
            <hr />
            <i class="fa fa-trophy fa-4x"></i>
            <br>

<?php echo $texto_sobre; ?>

        </div>
    </div>

</div>


<br>
<div class="row pad-botm">
    <div class="col-md-12">
        <h4 class="header-line">QUADRO INFORMATIVO</h4>
    </div>

</div>




<div class="row">
    <div class="col-md-6">
        <div class="panel panel-warning">
            <div class="panel-heading">
                <b>COMPETIÇÕES E RESULTADOS</b>
            </div>
            <div class="panel-body">
                <?php
                $consulta_inicial = $pdo->query("SELECT id_cp, id_cat, id_mod, tipo, id_comp FROM (SELECT cp.id_competicao_participante AS id_cp, cc.id_categoria_competicao AS id_cat, m.id_modalidade AS id_mod, m.tipo_disputa AS tipo, co.id_competicao AS id_comp, cp.data_mod, ROW_NUMBER() OVER (PARTITION BY co.id_competicao ORDER BY cp.data_mod DESC, cp.id_competicao_participante DESC) AS numero_linha FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.competicao co ON cp.id_competicao = co.id_competicao INNER JOIN momento_esportivo.modalidade m ON co.id_modalidade = m.id_modalidade INNER JOIN momento_esportivo.categoria_competicao cc ON co.id_categoria_competicao = cc.id_categoria_competicao) AS dados WHERE tipo = 1 OR numero_linha = 1 ORDER BY data_mod DESC LIMIT 5");
                $array_competicao = [];
                
                while ($linha = $consulta_inicial->fetch(PDO::FETCH_ASSOC)){
                    $array_competicao[] = [
                        'id_cp' => $linha['id_cp'],
                        'id_cat' => $linha['id_cat'],
                        'id_mod' => $linha['id_mod'],
                        'tipo' => $linha['tipo'],
                        'id_comp' => $linha['id_comp']
                    ];
                }

                foreach($array_competicao as $competicao){
                    $tipo = $competicao['tipo'];
                    $id_cp = $competicao['id_cp'];
                    $id_cat = $competicao['id_cat'];
                    $id_mod = $competicao['id_mod'];
                    $id_comp = $competicao['id_comp'];

                    if($tipo == 1){
                        $consulta = $pdo->prepare("SELECT co.nome AS competicao, m.nome AS modalidade, cc.categoria AS categoria, cd.nome AS atleta, eq.equipe AS equipe, cp.resultado AS resultado FROM momento_esportivo.competicao co INNER JOIN momento_esportivo.categoria_competicao cc ON co.id_categoria_competicao = cc.id_categoria_competicao INNER JOIN momento_esportivo.modalidade m ON co.id_modalidade = m.id_modalidade INNER JOIN momento_esportivo.competicao_participante cp ON cp.id_competicao = co.id_competicao INNER JOIN momento_esportivo.equipes eq ON cp.id_equipe = eq.id_equipe INNER JOIN momento_esportivo.competidor cd ON cp.id_competidor = cd.id_competidor WHERE cp.id_competicao_participante = :id_cp AND cc.id_categoria_competicao = :id_cat AND m.id_modalidade = :id_mod AND co.id_competicao = :id_comp");
                        $consulta->bindParam(":id_cp", $id_cp);
                        $consulta->bindParam(":id_cat", $id_cat);
                        $consulta->bindParam(":id_mod", $id_mod);
                        $consulta->bindParam(":id_comp", $id_comp);
                        $consulta->execute();

                        $linha = $consulta->fetch(PDO::FETCH_ASSOC);
                        $competicao = $linha['competicao'];
                        $categoria = $linha['categoria'];
                        $modalidade = $linha['modalidade'];
                        $at_eq = $linha['atleta'] . "(". $linha['equipe'] . ")";
                        $resultado = $linha['resultado'];
?>
                        <h5><strong><?php echo $categoria . ":" . $competicao . "(" . $modalidade . ")"; ?></strong></h5>
                        <div class="alert alert-success">
                            <b><?php echo $at_eq; ?></b>:<?php echo $resultado ?>
                        </div>

<?php
                    }
                    else{
                        $consulta = $pdo->prepare("SELECT cc.categoria AS categoria, co.nome AS competicao, m.nome AS modalidade, cd.nome AS atleta, eq.equipe AS equipe, cp.resultado AS resultado FROM momento_esportivo.competicao co INNER JOIN momento_esportivo.categoria_competicao cc ON co.id_categoria_competicao = cc.id_categoria_competicao INNER JOIN momento_esportivo.modalidade m ON co.id_modalidade = m.id_modalidade INNER JOIN momento_esportivo.competicao_participante cp ON co.id_competicao = cp.id_competicao INNER JOIN momento_esportivo.equipes eq ON cp.id_equipe = eq.id_equipe LEFT JOIN momento_esportivo.competidor cd ON cp.id_competidor = cd.id_competidor WHERE m.id_modalidade = :id_mod AND cp.id_competicao = :id_comp AND cc.id_categoria_competicao = :id_cat");
                        $consulta->bindParam(":id_cat", $id_cat);
                        $consulta->bindParam(":id_mod", $id_mod);
                        $consulta->bindParam(":id_comp", $id_comp);
                        $consulta->execute();

                        $linha= $consulta->fetch(PDO::FETCH_ASSOC);
                        $categoria = $linha['categoria'];
                        $competicao = $linha['competicao'];
                        $modalidade = $linha['modalidade'];
                        $atleta1 = $linha['atleta'] === null ? "" : $linha['atleta'];
                        if($atleta1 == ""){$at_eq1 = $linha['equipe'];}
                        else{$at_eq1 = $atleta1 . "(" . $linha['equipe'] . ")";}
                        $resultado1 = $linha['resultado'];

                        $linha= $consulta->fetch(PDO::FETCH_ASSOC);
                        $atleta2 = $linha['atleta'] === null ? "" : $linha['atleta'];
                        if($atleta2 == ""){$at_eq2 = $linha['equipe'];}
                        else{$at_eq2 = $atleta2 . "(" . $linha['equipe'] . ")";}
                        $resultado2 = $linha['resultado'];
?>
                        <h5><strong><?php echo $categoria . ":" . $competicao . "(" . $modalidade . ")"; ?></strong></h5>
                        <div class="alert alert-success">
                            <b><?php echo $at_eq1; ?></b>:<?php echo $resultado1 ?> X <?php echo $resultado2; ?>:<b><?php echo $at_eq2; ?></b> 
                        </div>
<?php
                    }

                }
                ?>    
                <!--<h5><strong><?php //echo $linha_competicao['categoria']; ?></strong></h5>
                <div class="alert alert-success">
                     <?php
                         //if($linha_competicao['tem_adversario']){
                             //$resultado = $linha_competicao['resultado'] . " X " . $linha_competicao['resultado_adversario'];
                             //if($resultado == " X "){
                                 $resultado = " Aguardando Realização ";
                            // }
                             //echo $linha_competicao['competidor'] . ": " . $resultado . " :" . $linha_competicao["adversario"];
                        // } else {
                            // $resultado = is_null($linha_competicao['resultado']) ? "Aguardando Realização" : $linha_competicao['resultado'];
                            // echo $linha_competicao['competidor'] . ": " . $resultado; 
                        // }
                    ?> 
                </div> -->
                <?php //} ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <b>EVENTOS</b>
            </div>
            <div class="panel-body">
                <?php
                $consulta_calendario = $pdo->query("SELECT * FROM momento_esportivo.calendario WHERE (data + hora) >=CURRENT_TIMESTAMP AND flag = 1 ORDER BY data ASC, hora ASC LIMIT 5");
                while ($linha_calendario = $consulta_calendario->fetch(PDO::FETCH_ASSOC)) {
                    $evento = $linha_calendario['evento'];
                    $local = $linha_calendario['local'];
                    $formatador_data = new IntlDateFormatter('pt_BR', IntlDateFormatter::LONG, IntlDateFormatter::NONE);
                    $data_formatada = $formatador_data->format(strtotime($linha_calendario['data'])); 
                    $hora = date('H:i', strtotime($linha_calendario['hora'])); 
                ?>    
                <h5><strong><?php echo $evento; ?></strong></h5>
                <div class="alert alert-info">
                    <?php echo $local . ": " . $data_formatada . " às " . $hora; ?>
                </div>
                <hr />
                <?php } ?>
            </div>
        </div>
    </div>


</div>

