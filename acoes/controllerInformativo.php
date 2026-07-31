<?php 
    ob_start();
    require "../config.php";

    if ($_POST['acao'] == "cadastrar"){
        $id_cat_info = filter_var(decrypt($_POST['categoria'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $titulo = filter_var($_POST['titulo']);
        $descricao = filter_var($_POST['descricao']);

        $insert = $pdo->prepare("INSERT INTO momento_esportivo.informativo (titulo, descricao, id_cat_info) VALUES (:titulo, :descricao, :id_cat_info)");
        $insert->bindParam(':titulo', $titulo);
        $insert->bindParam(':descricao', $descricao);
        $insert->bindParam(':id_cat_info', $id_cat_info);
        $inserido = $insert->execute();

        if ($inserido){
            $_SESSION['resultado'] = "cadastrado";
            header("location:../admin.php?pagina=listarInformativo");
        } else {
            echo "Erro ao cadastrar Informativo";
        }
    }

    elseif ($_POST['acao'] == "editar"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_cat_info = filter_var(decrypt($_POST['categoria'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $titulo = filter_var($_POST['titulo']);
        $descricao = filter_var($_POST['descricao']);

        $update = $pdo->prepare("UPDATE momento_esportivo.informativo SET titulo=:titulo, descricao=:descricao, id_cat_info=:id_cat_info WHERE id_info =:id_rec");
        $update->bindParam(':titulo', $titulo);
        $update->bindParam(':descricao', $descricao);
        $update->bindParam(':id_cat_info', $id_cat_info);
        $update->bindParam(':id_rec', $id_rec);
        $editado = $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
            header("location:../admin.php?pagina=listarInformativo");
        } else {
            echo "Erro ao editar Informativo";
        }
    }

    elseif($_POST['acao'] == "excluir"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

        $delete = $pdo->prepare("DELETE FROM momento_esportivo.informativo WHERE id_info = :id_rec");
        $delete->bindParam(':id_rec', $id_rec);
        $deletado = $delete->execute();

        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarInformativo");
        } else {
            echo "Erro ao excluir Informativo";
        }
    }
?>