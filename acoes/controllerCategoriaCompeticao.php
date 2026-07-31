<?php
    ob_start();
    require "../config.php";

    if($_POST['acao'] == "cadastrar"){
        $categoria = filter_var($_POST['categoria']);
        $descricao = filter_var($_POST['descricao']);
        $descricao = $descricao == "" ? null : $descricao;
        
        $insert = $pdo->prepare("INSERT INTO momento_esportivo.categoria_competicao (categoria, descricao) VALUES (:categoria, :descricao)");
        $insert->bindParam(":categoria", $categoria);
        $insert->bindParam(":descricao", $descricao);
        $inserido = $insert->execute();

        if($inserido){
            $_SESSION['resultado'] = "cadastrado";
            header("location:../admin.php?pagina=listarCategoriaCompeticao");
        } else {
            echo "Erro ao cadastrar Categoria de Competição";
        }
    }

    if($_POST['acao'] == "editar"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $categoria = $_POST['categoria'];
        $descricao = $_POST['descricao'];
        $descricao = $descricao == "" ? null : $descricao;

        $update = $pdo->prepare("UPDATE momento_esportivo.categoria_competicao SET categoria=:categoria, descricao=:descricao WHERE id_categoria_competicao=:id_rec");
        $update->bindParam(":categoria", $categoria);
        $update->bindParam(":descricao", $descricao);
        $update->bindParam(":id_rec", $id_rec);
        $editado = $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
            header("location:../admin.php?pagina=listarCategoriaCompeticao");
        } else {
            echo "Erro ao editar Categoria da Competição";
        }
    }

    if($_POST['acao'] == "excluir"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador),FILTER_SANITIZE_NUMBER_INT);

        $delete = $pdo->prepare("DELETE FROM momento_esportivo.categoria_competicao WHERE id_categoria_competicao = :id_rec");
        $delete->bindParam(":id_rec", $id_rec);
        $deletado = $delete->execute();

        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarCategoriaCompeticao");
        } else {
            echo "Erro ao excluir Categoria da Competição";
        }
    }
?>