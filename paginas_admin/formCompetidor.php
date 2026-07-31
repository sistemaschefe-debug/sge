<?php 

$op = $_GET['op'];

if ($op == "novo"){

?>
<form class="form-horizontal" method="post" action="acoes/controllerCompetidor.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Novo Competidor</div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="equipe">Equipe do Competidor *</label>
            <select class="form-control select" name="equipe" id="equipe" required>
                <option value="">Selecione a Equipe a que o Competidor pertence</option>
<?php 
                $equipes = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY id_equipe");
                while($linha = $equipes->fetch()){
?>
                    <option value="<?php echo encrypt($linha['id_equipe'],$codificador); ?>"><?php echo $linha['equipe']; ?></option>
<?php
                }
?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="competidor">Nome do Competidor *</label>
            <input type="text" name="competidor" id="competidor" class="form-control" placeholder="Digite o nome do Competidor" required>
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

elseif ($op == "editar") {
    $id_rec = filter_var(decrypt($_GET['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.competidor WHERE id_competidor = :id_rec");
    $consulta->bindParam(":id_rec", $id_rec);
    $consulta->execute();
    $linha = $consulta->fetch();
    $id_equipe = $linha['id_equipe'];
    $nome = $linha['nome'];
?>

<form class="form-horizontal" method="post" action="acoes/controllerCompetidor.php" enctype="multipart/form-data">
    <div class="alert alert-success" role="alert">Editar Competidor</div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="equipe">Equipe do Competidor *</label>
            <select class="form-control select" name="equipe" id="equipe" required>
                <option value="">Selecione a Equipe a que o Competidor pertence</option>
<?php 
                $equipes = $pdo->query("SELECT * FROM momento_esportivo.equipes ORDER BY id_equipe ASC");
                while($linha = $equipes->fetch()){
?>
                    <option value="<?php echo encrypt($linha['id_equipe'], $codificador); ?>" <?php if($linha['id_equipe'] == $id_equipe){ echo "selected"; } ?>><?php echo $linha['equipe']; ?></option>
<?php
                }
?>
            </select>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            <label for="competidor">Nome do Competidor *</label>
            <input value="<?php echo $nome; ?>" type="text" name="competidor" id="competidor" class="form-control" placeholder="Digite o nome do Competidor" required>
        </div>
    </div>

    <div class="form-group">
        <div class="col-sm-12">
            (*) Campos Obrigatórios
        </div>
    </div>
    
    <input name="id" id="id" type="hidden" value="<?php echo encrypt($id_rec,$codificador); ?>">
    <input name="acao" type="hidden" id="acao" value="editar"/>
    <div class="form-group">
        <div class="col-sm-12">
            <button type="submit" class="btn btn-primary">Salvar</button>
        </div>
    </div>

</form>
<?php
}

elseif ($op == "excluir"){
    $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.competidor WHERE id_competidor = :id_rec");
    $consulta->bindParam(':id_rec', $id_rec);
    $consulta->execute();
    $competidor = $consulta->fetch()['nome'];
?>
<form class="form-horizontal" method="post" action="acoes/controllerCompetidor.php">
  <div class="alert alert-success" role="alert">
    Confirma a Exclusão do Competidor: <b><?php echo $competidor; ?></b>?
  </div>

  <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>"/>
  <input name="acao" type="hidden" id="acao" value="excluir"/>
  <div class="col-12">
      <button type="submit" class="btn btn-primary">Excluir</button>
  </div>
</form>
<?php
}
?>