<?php 

$op = $_GET['op']; 

if ($op == "novo") { 

?>

<form class="form-horizontal" method="post" action="acoes/controllerCategoriaFoto.php" enctype="multipart/form-data">
<div class="alert alert-success" role="alert">Nova Categoria</div>

  <div class="form-group">
      <label for="titulo" class="col-sm-2 control-label">Título *</label>
    <div class="col-sm-10">
      <input type="text" name="titulo" class="form-control" id="titulo" placeholder="Título da Categoria de Foto" required="">
    </div>
  </div>
  
<div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      (*) Campos Obrigatórios
    </div>
  </div>
      
  <input name="acao" type="hidden" id="acao" value="cadastrar"/>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>
<?php } ?>

<?php
if ($op == "editar") { 
$id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$consulta = $pdo->prepare("SELECT * FROM momento_esportivo.categoria_fotos WHERE id_categoria_foto = :id_categoria_foto");
$consulta->bindParam(':id_categoria_foto', $id_rec);
$consulta->execute();
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$titulo = $linha['titulo_categoria_foto'];

?>

<form class="form-horizontal" method="post" action="acoes/controllerCategoriaFoto.php" enctype="multipart/form-data">
<div class="alert alert-success" role="alert">Editando Categoria de Foto</div>

  <div class="form-group">
      <label for="titulo" class="col-sm-2 control-label">Título *</label>
    <div class="col-sm-10">
      <input type="text" name="titulo" class="form-control" value="<?php echo $titulo ?>" id="titulo" placeholder="Título da Categoria de Foto" required="">
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      (*) Campos Obrigatórios
    </div>
  </div>
      
  <input name="id" type="hidden" id="id" value="<?php echo encrypt($linha['id_categoria_foto'],$codificador); ?>"/>
  <input name="acao" type="hidden" id="acao" value="editar"/>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>

<?php } ?>


<?php
if ($op == "excluir") { 
$id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$consulta = $pdo->prepare("SELECT * FROM momento_esportivo.categoria_fotos WHERE id_categoria_foto = :id_categoria_foto");
$consulta->bindParam(':id_categoria_foto', $id_rec);
$consulta->execute();
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$titulo = $linha['titulo_categoria_foto'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerCategoriaFoto.php">
<br>
  <div class="alert alert-success" role="alert">
    Confirma a Exclusão da Categoria de Foto: <b><?php echo $titulo; ?></b>?
  </div>

  <input name="id" type="hidden" id="id" value="<?php echo encrypt($linha['id_categoria_foto'],$codificador); ?>"/>
  <input name="acao" type="hidden" id="acao" value="excluir"/>
  <div class="col-12">
      <button type="submit" class="btn btn-primary">Excluir</button>
  </div>
</form>
<?php } ?>
