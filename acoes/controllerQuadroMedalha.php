<?php
ob_start();
require "../config.php";

if($_POST['acao'] == 'cadastrar'){
    $equipe = filter_var($_POST['equipe']);

    $insert = $pdo->prepare("INSERT INTO momento_esportivo.equipes (equipe) VALUES (:equipe)");
    $insert->bindParam(":equipe", $equipe);
    $inserido = $insert->execute();

    if ($inserido){
        $_SESSION['resultado'] = "cadastrado";

        header("location:../admin.php?pagina=listarQuadroMedalha");
    } else {
        echo "Erro ao cadastrar Equipe";
    }
}

if($_POST['acao'] == 'editar'){
    $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $ouro = $_POST['ouro'];
    $prata = $_POST['prata'];
    $bronze = $_POST['bronze'];

    $update = $pdo->prepare("UPDATE momento_esportivo.equipes SET ouro = :ouro, prata = :prata, bronze = :bronze WHERE id_equipe = :id");
    $update->bindParam(':ouro', $ouro);
    $update->bindParam(':prata', $prata);
    $update->bindParam(':bronze', $bronze);
    $update->bindParam(':id', $id);
    $editado = $update->execute();


    if ($editado){
        $_SESSION['resultado'] = "editado";

        header("location:../admin.php?pagina=listarQuadroMedalha");
    } else {
        echo "Erro ao Editar Quadro Medalha";
    }
}

if($_GET['acao'] == 'ouro'){
    $id_rec= filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $ouro = $pdo->prepare("UPDATE momento_esportivo.equipes set ouro = ouro + 1 WHERE id_equipe = :id");
    $ouro->bindParam(':id', $id_rec);
    $atualizado = $ouro->execute();

    if ($atualizado){
        $_SESSION['resultado'] = "medalha";

        header("location:../admin.php?pagina=listarQuadroMedalha");
    } else {
        echo "Erro ao adicionar 1 medalha de Ouro";
    }
}

if($_GET['acao'] == 'prata'){
    $id_rec= filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $prata = $pdo->prepare("UPDATE momento_esportivo.equipes set prata = prata + 1 WHERE id_equipe = :id");
    $prata->bindParam(':id', $id_rec);
    $atualizado = $prata->execute();

    if ($atualizado){
        $_SESSION['resultado'] = "medalha";

        header("location:../admin.php?pagina=listarQuadroMedalha");
    } else {
        echo "Erro ao adicionar 1 medalha de Prata";
    }
}

if($_GET['acao'] == 'bronze'){
    $id_rec= filter_var(decrypt($_GET['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $bronze = $pdo->prepare("UPDATE momento_esportivo.equipes set bronze = bronze + 1 WHERE id_equipe = :id");
    $bronze->bindParam(':id', $id_rec);
    $atualizado = $bronze->execute();

    if ($atualizado){
        $_SESSION['resultado'] = "medalha";

        header("location:../admin.php?pagina=listarQuadroMedalha");
    } else {
        echo "Erro ao adicionar 1 medalha de Bronze";
    }
}

if($_POST['acao'] == 'excluir'){
    $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $delete = $pdo->prepare("DELETE FROM momento_esportivo.equipes WHERE id_equipe = :id_equipe");
    $delete->bindParam(":id_equipe", $id);
    $deletado  = $delete->execute();

    if ($deletado){
        $_SESSION['resultado'] = "excluido";

        header("location:../admin.php?pagina=listarQuadroMedalha");

    } else {
        echo "Erro ao Excluir Equipe";
    }
}