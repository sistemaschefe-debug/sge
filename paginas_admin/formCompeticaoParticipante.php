<?php 
    $op = $_GET['op'];
    $id_cat = $_GET['cat'];

    if($op == "novo"){
        $id_competicao = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT c.nome AS nome, cc.categoria AS categoria, m.tipo_disputa AS tipo FROM momento_esportivo.competicao c INNER JOIN momento_esportivo.categoria_competicao cc ON c.id_categoria_competicao = cc.id_categoria_competicao INNER JOIN momento_esportivo.modalidade m ON c.id_modalidade = m.id_modalidade WHERE c.id_competicao = :id_competicao");
        $consulta->bindParam(':id_competicao', $id_competicao);
        $consulta->execute();
        $linha= $consulta->fetch();
        $competicao = $linha['nome'];
        $categoria = $linha['categoria'];
        $tipo = $linha['tipo'];

?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticaoParticipante.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Incluir participante na competição: <?php echo $competicao; ?> de <?php echo $categoria; ?></div>

<?php 
        if($tipo == 3){
            $equipe = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY id_equipe ASC");
?>
            <div class="form-group">
                <div class="col-sm-12">
                    <label for="equipe">Selecione a Equipe Participante *</label>
                    <select id="equipe" name="equipe" class="form-control" required>
                        <option value="">Selecione a Equipe participante do <?php echo $competicao; ?> de <?php echo $categoria; ?></option>
<?php
            while($linha = $equipe->fetch()){
?>
                        <option value="<?php echo encrypt($linha['id_equipe'],$codificador) ?>"><?php echo $linha['equipe']; ?></option>
<?php
            }
?>
                    </select>
                </div>
            </div>
<?php
        } else {
            $participante = $pdo->query("SELECT * FROM momento_esportivo.competidor co INNER JOIN momento_esportivo.equipes eq ON co.id_equipe = eq.id_equipe ORDER BY eq.id_equipe ASC");
            ?>
            <div class="form-group">
                <div class="col-sm-12">
                    <label for="participante">Selecione o Participante *</label>
                    <select id="participante" name="participante" class="form-control" required>
                        <option value="">Selecione o Participante do <?php echo $competicao; ?> de <?php echo $categoria; ?></option>
<?php
            while($linha = $participante->fetch()){
                echo "Estamos chegando aqui???"
?>
                        <option value="<?php echo encrypt($linha['id_competidor'],$codificador) ?>"><?php echo "(" . $linha['equipe'] . ") " . $linha['nome']; ?></option>
<?php
            }
?>
                    </select>
                </div>
            </div>
<?php
        }
?>
                    
            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="cat" type="hidden" id="cat" value="<?php echo $id_cat; ?>">
            <input name="acao" type="hidden" id="acao" value="cadastrar">
            <input name="competicao" type="hidden" id="competicao" value="<?php echo encrypt($id_competicao,$codificador); ?>">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
    if($op == "editar"){
        $id_cp_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta_cp = $pdo->prepare("SELECT eq.equipe AS equipe, co.nome AS competidor, c.nome AS competicao, cc.categoria AS categoria, cp.resultado AS resultado, cp.colocacao AS colocacao, cp.medalha AS medalha FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.equipes eq ON cp.id_equipe = eq.id_equipe LEFT JOIN momento_esportivo.competidor co ON cp.id_competidor = co.id_competidor INNER JOIN momento_esportivo.competicao c ON cp.id_competicao = c.id_competicao INNER JOIN momento_esportivo.categoria_competicao cc on c.id_categoria_competicao = cc.id_categoria_competicao WHERE cp.id_competicao_participante = :id_cp_rec");
        $consulta_cp->bindParam(":id_cp_rec", $id_cp_rec);
        $consulta_cp->execute();

        $linha = $consulta_cp->fetch(PDO::FETCH_ASSOC);
        $competicao = $linha['competicao'];
        $categoria = $linha['categoria'];
        $resultado = $linha['resultado'];
        $colocacao = $linha['colocacao'];
        $medalha = $linha['medalha'];
        $competidor = $linha['competidor'];

        if($competidor == ""){
            $participante_equipe =  $linha['equipe'];
        } else {
            $participante_equipe = $competidor . "(" . $linha['equipe'] . ")";
        }
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticaoParticipante.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">
                Informando os resultados para o(a) <?php echo $participante_equipe; ?> do(a) <?php echo $competicao; ?> de <?php echo $categoria; ?>!
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="colocacao">Colocação</label>
                    <input value="<?php echo $colocacao; ?>" type="number" name="colocacao" id="colocacao" class="form-control" placeholder="Informe a colocação do participante nesta prova">
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="resultado">Resultado</label>
                    <input value="<?php echo $resultado; ?>" type="text" name="resultado" id="resultado" class="form-control" placeholder="Informe o resultado do participante nesta prova">
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="medalha">Medalha</label>
                    <select id="medalha" name="medalha" class="form-control">
                        <option value="">Selecione a Medalha</option>
                        <option value="1" <?php if($medalha == 1) { echo "selected"; } ?>>Ouro</option>
                        <option value="2" <?php if($medalha == 2) { echo "selected"; } ?>>Prata</option>
                        <option value="3" <?php if($medalha == 3) { echo "selected"; } ?>>Bronze</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="cat" type="hidden" id="cat" value="<?php echo $id_cat; ?>">
            <input name="acao" type="hidden" id="acao" value="editar">
            <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_cp_rec, $codificador); ?>">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
    if($op == "excluir"){
        $id_cp_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta_cp = $pdo->prepare("SELECT eq.equipe AS equipe, co.nome AS competidor, c.nome AS competicao, cc.categoria AS categoria FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.equipes eq ON cp.id_equipe = eq.id_equipe LEFT JOIN momento_esportivo.competidor co ON cp.id_competidor = co.id_competidor INNER JOIN momento_esportivo.competicao c ON cp.id_competicao = c.id_competicao INNER JOIN momento_esportivo.categoria_competicao cc on c.id_categoria_competicao = cc.id_categoria_competicao WHERE cp.id_competicao_participante = :id_cp_rec");
        $consulta_cp->bindParam(":id_cp_rec", $id_cp_rec);
        $consulta_cp->execute();

        $linha = $consulta_cp->fetch(PDO::FETCH_ASSOC);
        $competicao = $linha['competicao'];
        $categoria = $linha['categoria'];
        $competidor = $linha['competidor'];

        if($competidor == ""){
            $participante_equipe =  $linha['equipe'];
        } else {
            $participante_equipe = $competidor . "(" . $linha['equipe'] . ")";
        }

        $conjunto = $participante_equipe . " do(a) " . $competicao . " de " . $categoria;
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticaoParticipante.php" >
            <br>
            <div class="alert alert-success" role="alert">
                Confirma a Exclusão do Participante: <?php echo $conjunto ?>
            </div>

            <input name="cat" type="hidden" id="cat" value="<?php echo $id_cat; ?>">
            <input type="hidden" name="id" id="id" value="<?php echo encrypt($id_cp_rec,$codificador); ?>">
            <input type="hidden" name="acao" id="acao" value="excluir">

            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary">Excluir</button>
            </div>

        </form>
<?php
    }
    if($op == "resultado_eq"){
        $id_comp = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta_equipe = $pdo->prepare("SELECT cp.id_competicao_participante AS id_cp, cp.resultado AS resultado, cp.colocacao AS colocacao, eq.equipe AS equipe, cp.id_equipe AS id_equipe, co.nome AS competicao, cc.categoria AS categoria FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.competicao co ON co.id_competicao = cp.id_competicao INNER JOIN momento_esportivo.categoria_competicao cc ON cc.id_categoria_competicao = co.id_categoria_competicao INNER JOIN momento_esportivo.equipes eq ON eq.id_equipe = cp.id_equipe WHERE cp.id_competicao = :id_comp ORDER BY cp.id_competicao_participante ASC");
        $consulta_equipe->bindParam(":id_comp", $id_comp);
        $consulta_equipe->execute();

        $linha = $consulta_equipe->fetch();
        $id_cp1 = $linha['id_cp'];
        $id1 = $linha['id_equipe'];
        $equipe1 = $linha['equipe'];
        $resultado1 = $linha['resultado'] === null ? "" : $linha['resultado'];
        $colocacao1 = $linha['colocacao'];
        $competicao = $linha['competicao'];
        $categoria = $linha['categoria'];

        $linha = $consulta_equipe->fetch();
        $id_cp2 = $linha['id_cp'];
        $id2 = $linha['id_equipe'];
        $equipe2 = $linha['equipe'];
        $resultado2 = $linha['resultado'] === null ? "" : $linha['resultado'];$colocacao2 = $linha['colocacao'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticaoParticipante.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Informando o Resuldado do(a) <b><?php echo $competicao; ?></b> de <b><?php echo $categoria; ?></b>!</div>

            <table class="table table-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th colspan="7">
                            <center>
                            <b><?php echo $competicao . " de " . $categoria; ?></b>
                            </center>
                        </th>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Vencedor</td>
                        <td>Equipe 1</td>
                        <td>Resultado</td>
                        <td style="text-align: center;"><b>X</b></td>
                        <td style="text-align: right;">Resultado</td>
                        <td style="text-align: right;">Equipe 2</td>
                        <td style="text-align: center;">Vencedor</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <center>
                                <input type="radio" name="vencedor" id="vencedor" value="<?php echo encrypt($id1,$codificador); ?>" <?php if($colocacao1 == 1){echo "checked";} ?>>
                            </center>
                        </td>
                        <td><?php echo $equipe1; ?></td>
                        <td><input type="text" name="resul1" id="resul1" class="form-control" placeholder="Informe o resultado da disputa" value="<?php echo $resultado1 ?>"></td>
                        <td style="text-align: center;"><b>X</b></td>
                        <td><input type="text" name="resul2" id="resul2" class="form-control" placeholder="Informe o resultado da disputa" value="<?php echo $resultado2 ?>"></td>
                        <td style="text-align: right;"><?php echo $equipe2; ?></td>
                        <td>
                            <center>
                                <input type="radio" name="vencedor" id="vencedor" value="<?php echo encrypt($id2,$codificador); ?>" <?php if($colocacao2 == 1){echo "checked";} ?>>
                            </center>
                        </td>
                    </tr>
                </tbody>
            </table>

            <input name="cat" type="hidden" id="cat" value="<?php echo $id_cat; ?>">
            <input type="hidden" name="comp" id="comp" value="<?php echo encrypt($id_comp,$codificador); ?>">
            <input type="hidden" name="cp1" id="cp1" value="<?php echo encrypt($id_cp1,$codificador); ?>">
            <input type="hidden" name="eq1" id="eq1" value="<?php echo encrypt($id1,$codificador); ?>">
            <input type="hidden" name="cp2" id="cp2" value="<?php echo encrypt($id_cp2,$codificador); ?>">
            <input type="hidden" name="eq2" id="eq2" value="<?php echo encrypt($id2,$codificador); ?>">
            <input name="acao" type="hidden" id="acao" value="resultado_eq">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
    if($op == "resultado_ind"){
       $id_comp = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta_ind = $pdo->prepare("SELECT cp.id_competicao_participante AS id_cp, cp.resultado AS resultado, cp.colocacao AS colocacao, eq.equipe AS equipe, cp.id_equipe AS id_equipe, co.nome AS competicao, cc.categoria AS categoria, c.nome AS competidor, c.id_competidor AS id_competidor FROM momento_esportivo.competicao_participante cp INNER JOIN momento_esportivo.competicao co ON co.id_competicao = cp.id_competicao INNER JOIN momento_esportivo.categoria_competicao cc ON cc.id_categoria_competicao = co.id_categoria_competicao INNER JOIN momento_esportivo.equipes eq ON eq.id_equipe = cp.id_equipe INNER JOIN momento_esportivo.competidor c ON cp.id_competidor = c.id_competidor  WHERE cp.id_competicao = :id_comp ORDER BY cp.id_competicao_participante ASC");
        $consulta_ind->bindParam(":id_comp", $id_comp);
        $consulta_ind->execute();

        $linha = $consulta_ind->fetch();
        $id_cp1 = $linha['id_cp'];
        $id_eq1 = $linha['id_equipe'];
        $equipe1 = $linha['equipe'];
        $competidor1 = $linha['competidor'];
        $eq_comp1 = $competidor1 . "(" . $equipe1 . ")";
        $id_c1 = $linha['id_competidor'];
        $resultado1 = $linha['resultado'] === null ? "" : $linha['resultado'];
        $colocacao1 = $linha['colocacao'];
        $competicao = $linha['competicao'];
        $categoria = $linha['categoria'];

        $linha = $consulta_ind->fetch();
        $id_cp2 = $linha['id_cp'];
        $id_eq2 = $linha['id_equipe'];
        $equipe2 = $linha['equipe'];
        $competidor2 = $linha['competidor'];
        $eq_comp2 = $competidor2 . "(" . $equipe2 . ")";
        $id_c2 = $linha['id_competidor'];
        $resultado2 = $linha['resultado'] === null ? "" : $linha['resultado'];
        $colocacao2 = $linha['colocacao'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCompeticaoParticipante.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Informando o Resultado do(a) <b><?php echo $competicao; ?></b> de <b><?php echo $categoria; ?></b>!</div>

            <table class="table talbe-hover table-striped table-bordered" id="">
                <thead>
                    <tr class="success">
                        <th colspan="7">
                            <center>
                                <b><?php echo $competicao . " de " . $categoria; ?></b>
                            </center>
                        </th>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Vencedor</td>
                        <td>Participante 1</td>
                        <td>Resultado</td>
                        <td style="text-align: center;"><b>X</b></td>
                        <td style="text-align: right;">Resultado</td>
                        <td style="text-align: right;">Participante 2</td>
                        <td style="text-align: center;">Vencedor</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <center>
                                <input type="radio" name="vencedor" id="vencedor" value="<?php echo encrypt($id_c1,$codificador); ?>" <?php if($colocacao1 == 1){echo "checked";} ?>>
                            </center>
                        </td>
                        <td><?php echo $eq_comp1; ?></td>
                        <td><input type="text" name="resul1" id="resul1" class="form-control" placeholder="Informe o resultado da disputa" value="<?php echo $resultado1 ?>"></td>
                        <td style="text-align: center;"><b>X</b></td>
                        <td><input type="text" name="resul2" id="resul2" class="form-control" placeholder="Informe o resultado da disputa" value="<?php echo $resultado2 ?>"></td>
                        <td style="text-align: right;"><?php echo $eq_comp2; ?></td>
                        <td>
                            <center>
                                <input type="radio" name="vencedor" id="vencedor" value="<?php echo encrypt($id_c2,$codificador); ?>" <?php if($colocacao2 == 1){echo "checked";} ?>>
                            </center>
                        </td>
                    </tr>
                </tbody>
            </table>

            <input name="cat" type="hidden" id="cat" value="<?php echo $id_cat; ?>">
            <input type="hidden" name="comp" id="comp" value="<?php echo encrypt($id_comp,$codificador); ?>">
            <input type="hidden" name="cp1" id="cp1" value="<?php echo encrypt($id_cp1,$codificador); ?>">
            <input type="hidden" name="eq1" id="eq1" value="<?php echo encrypt($id_eq1,$codificador); ?>">
            <input type="hidden" name="c1" id="c1" value="<?php echo encrypt($id_c1,$codificador); ?>">
            <input type="hidden" name="cp2" id="cp2" value="<?php echo encrypt($id_cp2,$codificador); ?>">
            <input type="hidden" name="eq2" id="eq2" value="<?php echo encrypt($id_eq2,$codificador); ?>">
            <input type="hidden" name="c2" id="c2" value="<?php echo encrypt($id_c2,$codificador); ?>">
            <input name="acao" type="hidden" id="acao" value="resultado_ind">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
?>