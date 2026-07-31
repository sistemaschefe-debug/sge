<?php 

$op = $_GET['op']; 

if ($op == "novo") { 
  

?>

<div class="alert alert-success" role="alert"><b>Cadastrando um Novo Usuário</b></div>
<form class="form-horizontal" method="post" action="acoes/controllerUsuario.php">

  <div class="form-group">
    <label for="nome" class="col-sm-2 control-label">Nome Completo</label>
    <div class="col-sm-10">
      <input type="text" name="nome" class="form-control" id="nome" placeholder="Nome Completo" required="">
    </div>
  </div>
  
  <div class="form-group">
    <label for="usuario" class="col-sm-2 control-label">Usuário</label>
    <div class="col-sm-10">
      <input type="text" name="usuario" class="form-control" id="usuario" placeholder="Nome de usuário" required="">
    </div>
  </div>
     
  <div class="form-group">
    <label for="senha" class="col-sm-2 control-label">Senha</label>
    <div class="col-sm-10">
      <input type="password" name="senha" class="form-control" id="senha" placeholder="Senha" required="">
    </div>
  </div>
    
  <div class="form-group">
    <label for="senha" class="col-sm-2 control-label">Confirme a Senha</label>
    <div class="col-sm-10">
      <input type="password" name="confirma_senha" class="form-control" id="confirma_senha" placeholder="Confirme a Senha" required oninput="validaSenha(this)">
    </div>
  </div>

  <div class="form-group">
    <label for="perfil" class="col-sm-2 control-label">Selecione o perfil:</label>
    <div class="col-sm-10">
     <select class="form-control select" name="perfil" id="perfil" required>
        <option value="">Selecione a Categoria</option>
        <option value="1">Perfil Administrador(pode realizar tudo no sistema)</option>
        <option value="2">Perfil ComSoc(Permite realizar ajustes na tela inicial, calendaŕo e galeria de fotos)</option>
        <option value="3">Perfil SEF(permite registro de competições e resultados)</option>
      </select>
    </div>
  </div>

  <input name="acao" type="hidden" id="acao" value="cadastrar"/>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>
<script>
function validaSenha (input){ 
	if (input.value != document.getElementById('senha').value) {
    input.setCustomValidity('Senhas não conferem. Digite corretamente a Senha e a Confirmação de senha!!!');
  } else {
    input.setCustomValidity('');
  }
} 
</script>
<?php } ?>

<?php
if ($op == "editar") { 
$id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$consulta = $pdo->query("SELECT * FROM momento_esportivo.usuarios
								WHERE id_usuario = '$id_rec'");
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$nome = $linha['nome'];
$usuario = $linha['usuario'];
$perfil = $linha['perfil'];

?>

<div class="alert alert-success" role="alert"><b>Editando Usuário</b></div>
<form class="form-horizontal" method="post" action="acoes/controllerUsuario.php" >

  <div class="form-group">
    <label for="nome" class="col-sm-2 control-label">Nome Completo</label>
    <div class="col-sm-10">
      <input type="text" name="nome" class="form-control" id="nome" value="<?php echo $nome ?>" placeholder="Nome Completo" required="">
    </div>
  </div>
  
  <div class="form-group">
    <label for="usuario" class="col-sm-2 control-label">Usuario</label>
    <div class="col-sm-10">
      <input type="text" name="usuario" class="form-control" id="usuario" value="<?php echo $usuario ?>" placeholder="Nome de usuário" required="">
    </div>
  </div>

  <div class="form-group">
    <label for="perfil" class="col-sm-2 control-label">Selecione o perfil:</label>
    <div class="col-sm-10">
     <select class="form-control select" name="perfil" id="perfil" required>
        <option value="">Selecione a Categoria</option>
        <option value="1" <?php if($perfil==1){echo "selected";}?>>Perfil Administrador(pode realizar tudo no sistema)</option>
        <option value="2" <?php if($perfil==2){echo "selected";}?>>Perfil ComSoc(Permite realizar ajustes na tela inicial, calendaŕo e galeria de fotos)</option>
        <option value="3" <?php if($perfil==3){echo "selected";}?>>Perfil SEF(permite registro de competições e resultados)</option>
      </select>
    </div>
  </div>
     
  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_usuario']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="editar"/>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>
<?php } ?>


<?php
if ($op == "editar_senha") { 
$id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$consulta = $pdo->query("SELECT * FROM momento_esportivo.usuarios WHERE id_usuario = '$id_rec'");
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$nome = $linha['nome'];

?>

<form class="form-horizontal" method="post" action="acoes/controllerUsuario.php" >
<div class="alert alert-sucess" role="alert">
    Editando Senha de <b><?php echo $nome; ?></b>?
  </div><br>
  <div class="form-group">
    <label for="senha" class="col-sm-2 control-label">Nova Senha</label>
    <div class="col-sm-10">
      <input type="password" name="senha" class="form-control" id="senha" placeholder="Senha" required>
    </div>
  </div><br>
    
  <div class="form-group">
    <label for="senha" class="col-sm-2 control-label">Confirme a Senha</label>
    <div class="col-sm-10">
      <input type="password" name="confirma_senha" class="form-control" id="confirma_senha" placeholder="Confirme a Senha" required oninput="validaSenha(this)">
    </div>
  </div>

  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_usuario']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="editar_senha"/>
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>
<script>
function validaSenha (input){ 
	if (input.value != document.getElementById('senha').value) {
    input.setCustomValidity('Senhas não conferem. Digite corretamente a Senha e a Confirmação de senha!!!');
  } else {
    input.setCustomValidity('');
  }
} 
</script>

<?php } ?>

<?php
if ($op == "excluir") { 
$id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$consulta = $pdo->query("SELECT * FROM momento_esportivo.usuarios WHERE id_usuario = '$id_rec'");
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$nome = $linha['nome'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerUsuario.php" >

  <div class="alert alert-success" role="alert">
      Confirma a Exclusão do Usuário <b><?php echo $nome; ?></b>?
  </div>

  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_usuario']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="excluir"/>
  <div class="col-12">
      <button type="submit" class="btn btn-primary">Excluir</button>
  </div>
</form>
<?php } ?>
