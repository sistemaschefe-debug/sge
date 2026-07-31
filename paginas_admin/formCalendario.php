<?php 

$op = $_GET['op'];
$cal = $_GET['cal'];

if ($op == "novo") { 

?>

  <form class="form-horizontal" method="post" action="acoes/controllerCalendario.php" enctype="multipart/form-data">
  <div class="alert alert-success" role="alert">Nova Entrada do Calendário de <?php if($cal == 'ev'){echo "Eventos";} else {echo "Premiação";}?></div>

    <div class="form-group">
      <div class="col-sm-12">
        <label for="evento">Evento * </label>
        <input type="text" name="evento" class="form-control" id="evento" placeholder="Nome do Evento. Ex: Prova de Futebol, Cerimônia de abertura, etc." required>
      </div>
    </div>
    
    <div class="form-group">
      <div class="col-sm-12">
        <label for="data">Data *</label>
        <input type="date" name="data" class="form-control" id="data" placeholder="Data do evento" required>
      </div>
    </div>

    <div class="form-group">
      <div class="col-sm-12">
        <label for="hora">Hora *</label>
        <input type="time" name="hora" class="form-control" id="hora" placeholder="Data do evento" required>
      </div>
    </div>

<?php 
  if($cal == "pr"){
?>
    <div class="form-group">
      <div class="col-sm-12">
        <label for="obs">Observação *</label>
        <input type="text" name="obs" class="form-control" id="obs" placeholder="Data do evento" required>
      </div>
    </div>
<?php
  }
?>

    <div class="form-group">
      <div class="col-sm-12">
        <label for="local">Local *</label>
        <input type="text" name="local" class="form-control" id="local" placeholder="Local onde ocorrerá o evento" required>
      </div>
    </div>
    
    <div class="form-group">
      <div class="col-sm-12">
        (*) Campos Obrigatórios
      </div>
    </div>
        
    <input name="cal" id="cal" type="hidden" value="<?php echo $cal; ?>">
    <input name="acao" type="hidden" id="acao" value="cadastrar">
    <div class="form-group">
      <div class="col-sm-12">
        <button type="submit" class="btn btn-primary">Salvar</button>
      </div>
    </div>
  </form>
<?php } ?>

<?php
if ($op == "editar") {
  $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
  $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.calendario WHERE id_calendario = :id_calendario");
  $consulta->bindParam(':id_calendario', $id_rec);
  $consulta->execute();
  $linha = $consulta->fetch(PDO::FETCH_ASSOC);

  $evento = $linha['evento'];
  $data = $linha['data'];
  $hora = $linha['hora'];
  $obs = $linha['obs'];
  $local = $linha['local'];
?>

  <form class="form-horizontal" method="post" action="acoes/controllerCalendario.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Editando Calendário de <?php if($cal == 'ev'){echo "Eventos";} else {echo "Premiação";}?></div>

    <div class="form-group">
      <div class="col-sm-12">
    <label for="evento">Título *</label>
        <input type="text" name="evento" class="form-control" value="<?php echo $evento ?>" id="evento" placeholder="Nome do Evento. Ex: Prova de Futebol, Cerimônia de abertura, etc." required>
      </div>
    </div>
    
    <div class="form-group">
      <div class="col-sm-12">
    <label for="data">Data *</label>
        <input type="date" name="data" class="form-control" value="<?php echo $data ?>" id="data" placeholder="Data do evento" required>
      </div>
    </div>

    <div class="form-group">
      <div class="col-sm-12">
    <label for="data">Hora *</label>
        <input type="time" name="hora" class="form-control" value="<?php echo $hora ?>" id="hora" placeholder="Data do evento" required>
      </div>
    </div>

<?php 
  if($cal == "pr"){
?>
    <div class="form-group">
      <div class="col-sm-12">
        <label for="obs">Observação *</label>
        <input type="text" name="obs" class="form-control" id="obs" placeholder="Data do evento" value="<?php echo $obs; ?>" required>
      </div>
    </div>
<?php
  }
?>

    <div class="form-group">
      <div class="col-sm-12">
    <label for="local">Local *</label>
        <input type="text" name="local" class="form-control" value="<?php echo $local ?>" id="local" placeholder="Local onde ocorrerá o evento" required>
      </div>
    </div>
    
    <div class="form-group">
      <div class="col-sm-12">
        (*) Campos Obrigatórios
      </div>
    </div>
        
    <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>"/>
    <input name="cal" id="cal" type="hidden" value="<?php echo $cal; ?>">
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
  $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
  $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.calendario WHERE id_calendario = :id_calendario");
  $consulta->bindParam(':id_calendario', $id_rec);
  $consulta->execute();
  $linha = $consulta->fetch(PDO::FETCH_ASSOC);

  $evento = $linha['evento'];
?>

  <form class="form-horizontal" method="post" action="acoes/controllerCalendario.php">
    <div class="alert alert-success" role="alert">
      Confirma a Exclusão do <?php if($cal == 'ev'){echo "Evento";} else {echo "Premiação";}?>: <b><?php echo $evento; ?></b>?
    </div>

    <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>"/>
    <input name="cal" id="cal" type="hidden" value="<?php echo $cal; ?>">
    <input name="acao" type="hidden" id="acao" value="excluir"/>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Excluir</button>
    </div>
  </form>
<?php } ?>