<?php
    $op = $_GET['op'];

    if ($op == "novo"){
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCategoriaCompeticao.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Nova Categoria de Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="categoria">Nome da Categoria *</label>
                    <input type="text" name="categoria" id="categoria" class="form-control" placeholder="Exemplo: Volei, Futebol, Judo, Tiro" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="descricao">Descrição da Categoria </label>
                    <input type="text" name="descricao" id="descricao" class="form-control" placeholder="Campo opicional para descrever a categoria">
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
    if ($op == "editar"){
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.categoria_competicao WHERE id_categoria_competicao = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $categoria = $linha['categoria'];
        $descricao = $linha['descricao'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCategoriaCompeticao.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Editando Categoria de Competição</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="categoria">Nome da Categoria *</label>
                    <input value="<?php echo $categoria; ?>" type="text" name="categoria" id="categoria" class="form-control" placeholder="Exemplo: Volei, Futebol, Judo, Tiro" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="descricao">Descrição da Categoria </label>
                    <input value="<?php echo $descricao; ?>" type="text" name="descricao" id="descricao" class="form-control" placeholder="Campo opicional para descrever a categoria">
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
    if ($op == "excluir"){
        $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.categoria_competicao WHERE id_categoria_competicao = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $categoria = $linha['categoria'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerCategoriaCompeticao.php">
            <br>
            <div class="alert alert-success" role="alert">
                Confirma a Exclusão da Categoria da Competição: <b><?php echo $categoria ?></b>?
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