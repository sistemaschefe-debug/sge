<?php
    ob_start();
    require "../config.php";

    if($_POST['acao'] == "cadastrar"){
        $nome = filter_var($_POST['nome']);
        $id_categoria_competicao = filter_var(decrypt($_POST['categoria'],$codificador),FILTER_SANITIZE_NUMBER_INT);
        $id_modalidade = filter_var(decrypt($_POST['modalidade'],$codificador),FILTER_SANITIZE_NUMBER_INT);

        $insert = $pdo->prepare("INSERT INTO momento_esportivo.competicao (nome, id_categoria_competicao, id_modalidade) VALUES (:nome, :id_categoria_competicao, :id_modalidade)");
        $insert->bindParam(":nome", $nome);
        $insert->bindParam(":id_categoria_competicao", $id_categoria_competicao);
        $insert->bindParam(":id_modalidade", $id_modalidade);
        $inserido = $insert->execute();

        if($inserido){
            $_SESSION['resultado'] = "cadastrado";
            header("location:../admin.php?pagina=listarCompeticao");
        } else {
            echo "Erro ao cadastrar Competição";
        }
    }

    if($_POST['acao'] == "editar"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador),FILTER_SANITIZE_NUMBER_INT);
        $nome = filter_var($_POST['nome']);
        $id_categoria_competicao = filter_var(decrypt($_POST['categoria'],$codificador),FILTER_SANITIZE_NUMBER_INT);
        $id_modalidade = filter_var(decrypt($_POST['modalidade'],$codificador),FILTER_SANITIZE_NUMBER_INT);

        $update = $pdo->prepare("UPDATE momento_esportivo.competicao SET nome=:nome, id_categoria_competicao=:id_categoria_competicao, id_modalidade=:id_modalidade WHERE id_competicao = :id_rec");
        $update->bindParam(":nome", $nome);
        $update->bindParam(":id_categoria_competicao", $id_categoria_competicao);
        $update->bindParam(":id_modalidade", $id_modalidade);
        $update->bindParam(":id_rec", $id_rec);
        $editado = $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
            header("location:../admin.php?pagina=listarCompeticao");
        } else {
            echo "Erro ao editar Competição";
        }
    }

    if($_POST['acao'] == "excluir"){
        $id_rec = filter_var(decrypt($_POST['id'],$codificador),FILTER_SANITIZE_NUMBER_INT);
        
        $delete = $pdo->prepare("DELETE FROM momento_esportivo.competicao WHERE id_competicao = :id_rec");
        $delete->bindParam(":id_rec", $id_rec);
        $deletado = $delete->execute();

        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarCompeticao");
        } else {
            echo "Erro ao excluir a Competição";
        }
    }

?>