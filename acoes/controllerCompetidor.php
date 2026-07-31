<?php
ob_start();
require "../config.php";

if ($_POST['acao'] == "cadastrar"){
    $id_equipe = filter_var(decrypt($_POST['equipe'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $competidor = filter_var($_POST['competidor']);

    $insert = $pdo->prepare("INSERT INTO momento_esportivo.competidor (nome, id_equipe) VALUES (:competidor, :id_equipe)");
    $insert->bindParam(":competidor", $competidor);
    $insert->bindParam(":id_equipe", $id_equipe);
    $inserido = $insert->execute();

    if ($inserido){
        $_SESSION['resultado'] = "cadastrado";

        header("location:../admin.php?pagina=listarCompetidor");
    } else {
        echo "Erro ao cadastrar Competidor";
    }
}

if ($_POST['acao'] == "editar"){
    $id_equipe = filter_var(decrypt($_POST['equipe'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $id_competidor = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $nome = filter_var($_POST['competidor']);

    $update = $pdo->prepare("UPDATE momento_esportivo.competidor SET nome = :nome, id_equipe = :id_equipe WHERE id_competidor = :id_competidor");
    $update->bindParam(':nome', $nome);
    $update->bindParam(':id_equipe', $id_equipe);
    $update->bindParam(':id_competidor', $id_competidor);
    $editado = $update->execute();

    if($editado) {
        $_SESSION['resultado'] = "editado";
        header("location:../admin.php?pagina=listarCompetidor");
    } else {
        echo "Erro ao editar Competidor";
    }
}

if ($_POST['acao'] == "excluir"){
    $id_competidor = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    $delete = $pdo->prepare("DELETE FROM momento_esportivo.competidor WHERE id_competidor = :id_competidor");
    $delete->bindParam(":id_competidor", $id_competidor);
    $deletado = $delete->execute();

    if($deletado){
        $_SESSION['resultado'] = "excluido";
        header("location:../admin.php?pagina=listarCompetidor");
    } else {
        echo "Erro ao excluir Competidor";
    }
}
?>