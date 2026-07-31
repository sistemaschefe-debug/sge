<?php 

$op = $_GET['op']; 
?>

<?php
if ($op == "novo") { 
?>

<form class="form-horizontal" method="post" action="acoes/controllerCarrossel.php" enctype="multipart/form-data">
  <div class="alert alert-success" role="alert">Novo Banner</div>
  
  <div class="form-group">
    <div class="col-sm-12">
      <label for="arquivo">Imagem: *</label>
      <input type="file" name="arquivo" accept="image/x-png, image/gif, image/jpeg" class="form-control" required>
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
      <label for="titulo">Título da Notícia: </label>
      <input class="form-control" type="text" name="titulo" id="titulo" placeholder="Texto a ser apresentado como título do Banner">
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
      <label for="descricao">Descrição da Notícia: </label>
      <input class="form-control" type="text" name="descricao" id="descricao" placeholder="Texto de Descrição sobre a notícia do Banner">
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

<?php } ?>


<?php
if ($op == "editar") { 
$id = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

$consulta = $pdo->prepare("SELECT * FROM momento_esportivo.carrossel WHERE id_carrossel = :id");
$consulta->bindParam(':id', $id);
$consulta->execute();
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$imagem = $linha['imagem_carrossel'];
$titulo = $linha['titulo'];
$descricao = $linha['descricao'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerCarrossel.php" enctype="multipart/form-data">
<div class="alert alert-success" role="alert">Editando Banner</div>

  <div class="form-group">
    <div class="col-sm-12">
      <center><img src="<?php echo $imagem ?>" class="img-responsive img-thumbnail"></center>
    </div>
  </div>
  
  <div class="form-group">
    <div class="col-sm-12">
      <label for="arquivo">Nova Imagem: </label>
      <input type="file" name="arquivo" accept="image/x-png, image/gif, image/jpeg" class="form-control">
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
      <label for="titulo">Título da Notícia: </label>
      <input class="form-control" type="text" name="titulo" id="titulo" placeholder="Texto a ser apresentado como título do Banner" value="<?php echo $titulo; ?>">
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
      <label for="descricao">Descrição da Notícia: </label>
      <input class="form-control" type="text" name="descricao" id="descricao" placeholder="Texto de Descrição sobre a notícia do Banner" value="<?php echo $descricao; ?>">
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
      (*) Campos Obrigatórios
    </div>
  </div>
      
  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_carrossel']; ?>"/>
  <input name="foto" type="hidden" id="foto" value="<?php echo $linha['imagem_carrossel']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="editar"/>
  <div class="form-group">
    <div class="col-sm-12">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>

<?php } ?>


<?php
if ($op == "excluir") { 
$id = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

$consulta = $pdo->prepare("SELECT * FROM momento_esportivo.carrossel WHERE id_carrossel = :id");
$consulta->bindParam(':id', $id);
$consulta->execute();
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$imagem = $linha['imagem_carrossel'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerCarrossel.php" enctype="multipart/form-data">
<div class="alert alert-success" role="alert">Excluindo um Banner</div>

  <div class="form-group">
    <div class="col-sm-12">
      <center><img src="<?php echo $imagem ?>" class="img-responsive img-thumbnail"></center>
    </div>
  </div>
      
  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_carrossel']; ?>"/>
  <input name="foto" type="hidden" id="foto" value="<?php echo $linha['imagem_carrossel']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="excluir"/>
  <div class="form-group">
    <div class="col-sm-12">
      <button type="submit" class="btn btn-primary">Excluir</button>
    </div>
  </div>
</form>

<?php } ?>