<?php
    ob_start();
    require_once("../config.php");

    if ($_POST['acao'] == "cadastrar"){
        $categoria = filter_var($_POST['categoria']);
        $observacao = filter_var($_POST['observacao']);

        $insert = $pdo->prepare("INSERT INTO momento_esportivo.categoria_informativo (categoria, observacao) VALUES(:categoria, :observacao)");
        $insert->bindParam(':categoria', $categoria);
        $insert->bindParam(':observacao', $observacao);
        $inserido = $insert->execute();

        if($inserido){
            $_SESSION['resultado'] = "cadastrado";
            header("location:../admin.php?pagina=listarCategoriaInformativo");
        } else {
            echo "Erro ao inserir a Categoria do Informativo";
        }
    }
    elseif($_POST['acao'] == "editar"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $categoria = filter_var($_POST['categoria']);
        $observacao = filter_var($_POST['observacao']);

        $update = $pdo->prepare("UPDATE momento_esportivo.categoria_informativo SET categoria=:categoria, observacao=:observacao WHERE id_cat_info=:id_rec");
        $update->bindParam(':categoria', $categoria);
        $update->bindParam(':observacao', $observacao);
        $update->bindParam(':id_rec', $id_rec);
        $editado = $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
            header("location:../admin.php?pagina=listarCategoriaInformativo");
        } else {
            echo "Erro ao Editar a Categoria";
        }
    }
    elseif($_POST['acao'] == "excluir"){
        $id_rec = filter_var(decrypt($_POST['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
        $delete = $pdo->prepare("DELETE FROM momento_esportivo.categoria_informativo WHERE id_cat_info = :id_rec");
        $delete->bindParam(':id_rec', $id_rec);
        $deletado = $delete->execute();
        
        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarCategoriaInformativo");
        } else {
            echo "Erro ao deletar Categoria";
        }
    }
?>