<?php
    ob_start();
    require "../config.php";

    if($_POST['acao'] == "cadastrar"){
        $nome = filter_var($_POST['nome']);
        $tipo_disputa = filter_var($_POST['tipo']);

        $insert = $pdo->prepare("INSERT INTO momento_esportivo.modalidade (nome,tipo_disputa) VALUES (:nome, :tipo_disputa)");
        $insert->bindParam(":nome", $nome);
        $insert->bindParam(":tipo_disputa", $tipo_disputa);
        $inserido = $insert->execute();

        if($inserido){
            $_SESSION['resultado'] = "cadastrado";
            header("location:../admin.php?pagina=listarModalidade");
        } else {
            echo "Erro ao cadastrar Modalidade";
        }
    }

    if($_POST['acao'] == "editar"){
        $id_rec = filter_var(decrypt($_POST['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $nome = filter_var($_POST['nome']);
        $tipo_disputa = filter_var($_POST['tipo']);

        $update = $pdo->prepare("UPDATE momento_esportivo.modalidade SET nome = :nome, tipo_disputa = :tipo_disputa WHERE id_modalidade = :id_rec");
        $update->bindParam(":nome" , $nome);
        $update->bindParam(":tipo_disputa", $tipo_disputa);
        $update->bindParam(":id_rec", $id_rec);
        $editado = $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
            header("location:../admin.php?pagina=listarModalidade");
        } else {
            echo "Erro ao editar Modalidade";
        }
    }

    if($_POST['acao'] == "excluir"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador),FILTER_SANITIZE_NUMBER_INT);

        $delete = $pdo->prepare("DELETE FROM momento_esportivo.modalidade WHERE id_modalidade = :id_rec");
        $delete->bindParam(":id_rec", $id_rec);
        $deletado = $delete->execute();

        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarModalidade");
        } else {
            echo "Erro ao excluir Modalidade";
        }
    }
?>