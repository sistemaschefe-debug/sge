<?php

$op = $_GET['op'];
$perfil = $_SESSION['perfil'];

if ($op == "novo"){
    if($perfil != 1){
        header("location:../admin.php?pagina=listarQuadroMedalha");
    }
?>

    <form class="form-horizontal" method="post" action="acoes/controllerQuadroMedalha.php" enctype="multipart/form-data">
        <div class="alert alert-success" role="alert">Nova Entrada de Equipe na Competição</div>

        <div class="form-group">
            <div class="col-sm-12">
                <label for="titulo">Equipe *</label>
                <input type="text" name="equipe" class="form-control" id="equipe" placeholder="Insira o nome da equipe que irá receber as medalhas" required/>
            </div>
        </div>

        <div class="form-group">
            <div class="col-sm-12">
                (*) Campos Obrigatórios
            </div>
        </div>

        <input type="hidden" name="acao" id="acao" value="cadastrar"/>
        
        <div class="form-group">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </div>
    </form>

<?php } ?>

<?php 

if ($op == "editar"){
    $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.equipes WHERE id_equipe = :id_equipe");
    $consulta->bindParam(":id_equipe", $id_rec);
    $consulta->execute();
    $linha = $consulta->fetch(PDO::FETCH_ASSOC);

    $equipe = $linha['equipe'];
    $ouro = $linha['ouro'];
    $prata = $linha['prata'];
    $bronze = $linha['bronze'];

?>

    <form class="form-horizontal" method="post" action="acoes/controllerQuadroMedalha.php" enctype="multipart/form-data">
        <div class="alert alert-success" role="alert">Editando Quadro Medalha da <b><?php echo $equipe; ?></b></div>

        <div class="table-responsive" style="padding: 15px">
        <table class="table table-hover table-striped table-bordered" id="">
            <thead>
                <tr class="success">
                    <th>Equipe</th>
                    <th>Ouro *</th>
                    <th>Prata *</th>
                    <th>Bronze *</th>
                    <th>Salvar</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $equipe; ?></td>
                    <td><input type="text" name="ouro" id="ouro" value="<?php echo $ouro;?>" required></td>
                    <td><input type="text" name="prata" id="prata" value="<?php echo $prata;?>" required></td>
                    <td><input type="text" name="bronze" id="bronze" value="<?php echo $bronze;?>" required></td>
                    <td><button type="submit" class="btn btn-primary">Salvar</button></td>
                </tr>
            </tbody>
        </table>

        <div class="form-group">
            <div class="col-sm-12">
                (*) Campos Obrigatórios
            </div>
        </div>
        
        <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>"/>
        <input name="acao" type="hidden" id="acao" value="editar"/>
    </form>

<?php } ?>

<?php

if ($op == "ouro"){
    $id_enc = $_GET['id'];
    header("location:../acoes/controllerQuadroMedalha.php?acao=ouro&id=$id_enc");
}

if ($op == "prata"){
    $id_enc = $_GET['id'];
    header("location:../acoes/controllerQuadroMedalha.php?acao=prata&id=$id_enc");
}

if ($op == "bronze"){
    $id_enc = $_GET['id'];
    header("location:../acoes/controllerQuadroMedalha.php?acao=bronze&id=$id_enc");
}

?>

<?php

if ($op == "excluir"){
    if($perfil != 1){
        header("location:../admin.php?pagina=listarQuadroMedalha");
    }
    $id_rec = filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.equipes WHERE id_equipe = :id_equipe");
    $consulta->bindParam(':id_equipe', $id_rec);
    $consulta->execute();
    $linha = $consulta->fetch(PDO::FETCH_ASSOC);

    $equipe=$linha["equipe"];
?>

    <form class="form-horizontal" method="post" action="acoes/controllerQuadroMedalha.php">
        <div class="alert alert-success" role="alert">
            Confirma a Exclusão da <b><?php echo $equipe;?></b> do evento?
        </div>

        <input name="id" type="hidden" id="id" value="<?php echo encrypt($id_rec,$codificador); ?>"/>
        <input name="acao" type="hidden" id="acao" value="excluir"/>
        <div class="col=-sm-12">
            <button type="submit" class="btn btn-primary">Excluir</button>
        </div>
    </form>

<?php } ?>
