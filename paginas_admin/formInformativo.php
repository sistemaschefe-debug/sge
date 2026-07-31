<?php
    $op = $_GET['op'];

    if($op == "novo"){
?>
<form class="form-horizontal" method="post" action="acoes/controllerInformativo.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Novo Informativo</div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="categoria">Categoria do Informativo *</label>
            <select class="form-control select" name="categoria" id="categoria" required>
                <option value="">Selecione a Categoria</option>
<?php 
                $categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_informativo ORDER BY id_cat_info DESC");
                while($linha = $categoria->fetch()){
?>

                    <option value="<?php echo encrypt($linha['id_cat_info'],$codificador); ?>"><?php echo $linha['categoria']; ?></option>
<?php            
                }
?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Exemplo: Nome do restaurante, nome do evento, nome do local, etc" required>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="descricao">Descrição do Informativo *</label>
            <input type="text" name="descricao" id="descricao" class="form-control" placeholder="Descrição sobre o título do informativo." required>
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
    elseif($op == 'editar'){
        $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.informativo WHERE id_info = :id_rec");
        $consulta->bindParam(':id_rec', $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);

        $titulo = $linha['titulo'];
        $descricao = $linha['descricao'];
        $id_cat_info = $linha['id_cat_info'];
?>
<form class="form-horizontal" method="post" action="acoes/controllerInformativo.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Editar Informativo</div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="categoria">Categoria *</label>
            <select class="form-control select" name="categoria" id="categoria" required>
                <option value="">Selecione a Categoria</option>
<?php 
                $categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_informativo ORDER BY id_cat_info DESC");
                while($linha = $categoria->fetch()){
?>
                    <option value="<?php echo encrypt($linha['id_cat_info'],$codificador); ?>" <?php if($linha['id_cat_info']==$id_cat_info){echo "selected" ;} ?>><?php echo $linha['categoria'] ?></option>
<?php
                }
?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="titulo">Título *</label>
            <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Exemplo: Nome do restaurante, nome do evento, nome do local, etc" required value="<?php echo $titulo; ?>">
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="descricao">Descrição do Informativo *</label>
            <input type="text" name="descricao" id="descricao" class="form-control" placeholder="Descrição sobre o título do informativo." required value="<?php echo $descricao; ?>">
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            (*) Campos Obrigatórios
        </div>
    </div>

    <input name="acao" type="hidden" id="acao" value="editar">
    <input type="hidden" name="id" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>">

    <div class="form-group">
        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </div>

</form>

<?php
    }
    elseif($op == "excluir"){
        $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.informativo WHERE id_info = :id_rec");
        $consulta->bindParam(':id_rec', $id_rec);
        $consulta->execute();
        $linha = $consulta->fetch(PDO::FETCH_ASSOC);
        $titulo = $linha['titulo'];
        $id_info = $linha['id_info'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerInformativo.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">
        Confirma a Exclusão do Informativo: <b><?php echo $titulo; ?></b>?
    </div>

    <input name="acao" type="hidden" id="acao" value="excluir">
    <input type="hidden" name="id" id="id" value="<?php echo encrypt($id_info,$codificador); ?>">

    <div class="col-12">
      <button type="submit" class="btn btn-primary">Excluir</button>
    </div>

</form>

<?php
    }
?>