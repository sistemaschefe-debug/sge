<?php 
  $op = $_GET['op']; 
?>

<?php
  if ($op == "novo") { 
?>

  <form class="form-horizontal" method="post" action="acoes/controllerFoto.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Nova Foto</div>
    
      <div class="form-group">
        <div class="col-sm-12">
          <label for="arquivo">Foto *</label>
          <input type="file" name="arquivo" accept="image/x-png, image/gif, image/jpeg" class="form-control" required>
        </div>
      </div>
    
      <div class="form-group">
        <div class="col-sm-12">
          <label for="titulo">Título da Foto *</label>
          <input type="text" name="titulo" class="form-control" placeholder="Digite o título da Foto" required>
        </div>
      </div>
    
      <div class="form-group">
        <div class="col-sm-12"> 
          <label for="categoria">Categoria *</label>
          <select class="form-control select2" name="categoria" required>
          <?php
            $consulta = $pdo->query("SELECT * FROM momento_esportivo.categoria_fotos ORDER BY titulo_categoria_foto ASC");
            while($linha = $consulta->fetch()) {
          ?>
              <option value="<?php echo $linha['id_categoria_foto'] ?>"><?php echo $linha['titulo_categoria_foto']; ?></option>
<?php       } ?>
          </select>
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

    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.fotos INNER JOIN momento_esportivo.categoria_fotos ON id_categoria_foto = cod_categoria_foto WHERE id_foto = :id");
    $consulta->bindParam(':id', $id);
    $consulta->execute();
    $linha = $consulta->fetch(PDO::FETCH_ASSOC);

    $titulo = $linha['titulo'];
    $imagem = $linha['foto'];
    $categoria = $linha['id_categoria_foto'];

?>

    <form class="form-horizontal" method="post" action="acoes/controllerFoto.php" enctype="multipart/form-data">
      <div class="alert alert-success" role="alert">Editando Foto</div>

      <div class="form-group">
        <div class="col-sm-12">
          <center><img src="<?php echo $imagem ?>" class="img-responsive img-thumbnail"></center>
        </div>
      </div>
  
      <div class="form-group">
        <div class="col-sm-12">
          <label for="arquivo">Arquivo </label>
          <input type="file" name="arquivo" accept="image/x-png, image/gif, image/jpeg" class="form-control">
        </div>
      </div>
  
      <div class="form-group">
        <div class="col-sm-12">
          <label for="titulo">Título *</label>
          <input type="text" name="titulo" class="form-control" required value="<?php echo $titulo ?>">
        </div>
      </div>
  
      <div class="form-group">
        <div class="col-sm-12"> 
          <label for="categoria">Categoria *</label>
          <select class="form-control select2" name="categoria" required>
            <option value="<?php echo $categoria ?>"><?php echo $linha['titulo_categoria_foto']; ?></option>
            <?php
              $consulta_categoria = $pdo->query("SELECT * FROM momento_esportivo.categoria_fotos WHERE id_categoria_foto <> '$categoria'");
              
              while($linha_categoria = $consulta_categoria->fetch()) {
            ?>
              <option value="<?php echo $linha_categoria['id_categoria_foto'] ?>"><?php echo $linha_categoria['titulo_categoria_foto']; ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <div class="col-sm-12">
          (*) Campos Obrigatórios
        </div>
      </div>
      
      <input name="id" type="hidden" id="id" value="<?php echo encrypt($linha['id_foto'],$codificador); ?>"/>
      <input name="imagem" type="hidden" id="imagem" value="<?php echo $linha['foto']; ?>"/>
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

    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.fotos WHERE id_foto = :id");
    $consulta->bindParam(':id', $id);
    $consulta->execute();
    $linha = $consulta->fetch(PDO::FETCH_ASSOC);

    $titulo = $linha['titulo'];
    $imagem = $linha['foto'];
?>

    <form class="form-horizontal" method="post" action="acoes/controllerFoto.php" enctype="multipart/form-data">
      <div class="alert alert-success" role="alert">Excluindo a Foto <?php echo $titulo ?></div>

      <div class="form-group">
        <div class="col-sm-12">
          <center><img src="<?php echo $imagem ?>" class="img-responsive img-thumbnail"></center>
        </div>
      </div>
      
      <input name="id" type="hidden" id="id" value="<?php echo $_GET['id']; ?>"/>
      <input name="imagem" type="hidden" id="imagem" value="<?php echo $imagem; ?>"/>
      <input name="acao" type="hidden" id="acao" value="excluir"/>
      <div class="form-group">
        <div class="col-sm-12">
          <button type="submit" class="btn btn-primary">Excluir</button>
        </div>
      </div>
    </form>
<?php } ?>