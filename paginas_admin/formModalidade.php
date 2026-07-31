<?php
    $op = $_GET['op'];

    if ($op == "novo"){
?>
        <form class="form-horizontal" method="post" action="acoes/controllerModalidade.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Nova Modalidade de Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="nome">Nome da Modalidade *</label>
                    <input type="text" name="nome" id="nome" class="form-control" placeholder="Exemplo: meio leve, pesado, individual, etc" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="tipo">Tipo de Disputa *</label>
                    <select class="form-control" name="tipo" id="tipo" required>
                        <option value="">Selecione o Tipo de Disputa</option>
                        <option value="1">Individual Classificatória</option>
                        <option value="2">Confronto Individual</option>
                        <option value="3">Confronto de Equipes</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="acao" type="hidden" id="acao" value="cadastrar">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
    elseif($op == "editar"){
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.modalidade WHERE id_modalidade = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $nome = $linha['nome'];
        $tipo_disputa = $linha['tipo_disputa'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerModalidade.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Editando a Modalidade de Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="nome">Nome da Modalidade *</label>
                    <input value="<?php echo $nome; ?>" type="text" name="nome" id="nome" class="form-control" placeholder="Exemplo: meio leve, pesado, individual, etc" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="tipo">Tipo de Disputa *</label>
                    <select class="form-control" name="tipo" id="tipo" required>
                        <option value="">Selecione o Tipo de Disputa</option>
                        <option value="1" <?php if($tipo_disputa == 1){echo "selected";}?>>Individual Classificatória</option>
                        <option value="2" <?php if($tipo_disputa == 2){echo "selected";}?>>Confronto Individual</option>
                        <option value="3" <?php if($tipo_disputa == 3){echo "selected";}?>>Confronto de Equipes</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="acao" type="hidden" id="acao" value="editar">
            <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }

    elseif($op == "excluir"){
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.modalidade WHERE id_modalidade = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $nome = $linha['nome'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerModalidade.php">
            <br>
            <div class="alert alert-success" role="alert">
                Confirma a Exclusão da Modalidade: <b><?php echo $nome ?></b>?
            </div>
            
            <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>">
            <input name="acao" id="acao" type="hidden" value="excluir">
            
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary">Excluir</button>
            </div>
        </form>
<?php
    }
?>