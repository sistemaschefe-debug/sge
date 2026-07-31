<?php
    $op = $_GET['op'];  
?>

<?php
    if ($op == "novo"){
?>
        <form class="form-horizontal" method="post" action="acoes/controllerMapas.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Novo Mapa Informativo</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="mapa">Mapa *</label>
                    <input type="file" name="mapa" id="mapa" accept="image/x-png, image/gif, image/jpeg" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="titulo">Título *</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Título para usar na listagem dos mapas" required>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="acao" type="hidden" id="acao" value="cadastrar"/>
            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </form>
<?php
    }
    if ($op == "editar"){
        $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.mapas WHERE id_mapa = :id");
        $consulta->bindParam(':id', $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $titulo = $linha['titulo'];
        $mapa = $linha['mapa'];

?>
        <form class="form-horizontal" method="post" action="acoes/controllerMapas.php" enctype="multipart/form-data">
            <div class="alert alert-success" role="alert">Editando Mapa Informativo</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <center><img src="<?php echo $mapa; ?>" class="img-responsive img-thumbnail"></center>
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="mapa">Mapa </label>
                    <input type="file" name="mapa" id="mapa" accept="image/x-png, image/gif, image/jpeg" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    <label for="titulo">Título *</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" required value="<?php echo $titulo; ?>">
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-12">
                    (*) Campos Obrigatórios
                </div>
            </div>

            <input name="id" id="id" type="hidden" value="<?php echo encrypt($id_rec,$codificador); ?>">
            <input name="imagem"  type="hidden" id="imagem" value="<?php echo $mapa; ?>">
            <input name="acao" id="acao" type="hidden" value="editar">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </div>

        </form>
<?php
    }
    if ($op == 'excluir'){
        $id = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.mapas WHERE id_mapa = :id");
        $consulta->bindParam(':id', $id);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $titulo = $linha['titulo'];
        $mapa = $linha['mapa'];
?>
        <form class="form-horizontal" method="post" action="acoes/controllerMapas.php" enctype="multipart/form-data">
            <div class="alert alert-success" roel="alert">Excuindo o Mapa <?php  echo $titulo; ?> ?</div>

            <div class="form-group">
                <div class="col-sm-12">
                    <center><img src="<?php echo $mapa; ?>" class="img-responsive img-thumbnail"></center>
                </div>
            </div>

            <input name="id" id="id" type="hidden" value="<?php echo $_GET['id']; ?>">
            <input name="imagem" type="hidden" id="imagem" value="<?php echo $mapa; ?>">
            <input name="acao" type="hidden" id="acao" value="excluir">

            <div class="form-group">
                <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Excluir</button>
                </div>
            </div>

        </form>
<?php
    }
?>