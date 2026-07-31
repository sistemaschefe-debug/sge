<?php

    $op = $_GET['op'];

    if($op == 'novo'){
?>
<form class="form-horizontal" method="post" action="acoes/controllerCategoriaInformativo.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Nova Categoria de Informativo</div>
    <div class="form-group">
        <label for="categoria">Nome da Categoria *</label>
        <div class="col-sm-12">
            <input type="text" name="categoria" id="categoria" class="form-control" placeholder="Exemplos: Aonde ir? O que fazer? Eventos culturais, etc." required>
        </div>
    </div>
    <div class="form-group">
        <label for="observacao">Observações sobre a Categoria *</label>
        <div class="col-sm-12">
            <input type="text" name="observacao" id="observacao" class="form-control" placeholder="O que deve ser cadastrado nessa categoria." required>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-12">(*) Campos Obrigatórios</div>
    </div>
    <input type="hidden" name="acao" id="acao" value="cadastrar">
    <div class="form-group">
        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </div>
</form>   
<?php
    } elseif($op == "editar"){
        $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.categoria_informativo WHERE id_cat_info = :id_rec");
        $consulta->bindParam(":id_rec", $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $categoria = $linha['categoria'];
        $observacao = $linha['observacao'];
?>
<form class="form-horizontal" method="post" action="acoes/controllerCategoriaInformativo.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Editando Categoria do Informativo</div>
    <div class="form-group">
        <label for="categoria>Nome da Categoria *</label>
        <div class="col-sm-12">
            <input type="text" name="categoria" id="categoria" class="form-control" value="<?php echo $categoria; ?>" placeholder="Exemplos: Aonde ir? O que fazer? Eventos culturais, etc." required>
        </div> 
    </div>
    <div class="form-group">
        <label for="observacao">Observações sobre a Categoria *</label>
        <div class="col-sm-12">
            <input type="text" name="observacao" id="observacao" class="form-control" value="<?php echo $observacao; ?>" placeholder="O que deve ser cadastrado nessa categoria." required>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-12">(*) Campos Obrigatórios</div>
    </div>
    <input type="hidden" name="id" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>">
    <input type="hidden" name="acao" id="acao" value="editar">
    <div class="form-group">
        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </div>
</form>
<?php
    } elseif($op == "excluir"){
        $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT categoria FROM momento_esportivo.categoria_informativo WHERE id_cat_info = :id_rec");
        $consulta->bindParam(':id_rec',$id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $categoria = $linha['categoria'];
?>
<form class="form-horizontal" method="post" action="acoes/controllerCategoriaInformativo.php">
    <br>
    <div class="alert alert-success" role="alert">
        Confirma a Exclusão da Categoria do Informativo: <b><?php echo $categoria; ?></b>?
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