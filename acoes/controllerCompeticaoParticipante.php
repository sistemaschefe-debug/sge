<?php
    ob_start();
    require "../config.php";
    $id_cat = $_POST['cat'];
    
    if($_POST['acao'] == "cadastrar"){
        $id_competicao = filter_var(decrypt($_POST['competicao'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        if(isset($_POST['equipe'])){
            $id_equipe  = filter_var(decrypt($_POST['equipe'], $codificador), FILTER_SANITIZE_NUMBER_INT);
            $id_competidor = null;   
        } elseif(isset($_POST['participante'])){
            $id_competidor = filter_var(decrypt($_POST['participante'],$codificador), FILTER_SANITIZE_NUMBER_INT);
            $consulta = $pdo->prepare("SELECT id_equipe FROM momento_esportivo.competidor WHERE id_competidor = :id_competidor");
            $consulta->bindParam(":id_competidor", $id_competidor);
            $consulta->execute();
            $id_equipe = $consulta->fetch()['id_equipe'];

        }

        $insert = $pdo->prepare("INSERT INTO momento_esportivo.competicao_participante (id_competicao, id_equipe, id_competidor)VALUES (:id_competicao,:id_equipe,:id_competidor)");
        $insert->bindParam(":id_competicao", $id_competicao);
        $insert->bindParam(":id_equipe", $id_equipe);
        $insert->bindParam("id_competidor", $id_competidor);
        try{
            $inserido = $insert->execute();
            
            $_SESSION['resultado'] = "cadastrado";
            

        } catch (PDOException $e){
            if($e->getCode() == "23505"){
                $_SESSION['erro'] = "Este participante já está cadastrado nesta competição.";
            } else {
                echo "Erro ao cadastrar participante";
            }

        }
        header("location:../admin.php?pagina=listarCompeticaoParticipante&cat=$id_cat");   
    }

    if($_POST['acao'] == "editar"){
        $id_cp = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $colocacao = $_POST['colocacao'] != "" ? filter_var($_POST['colocacao']): null;
        $resultado = $_POST['resultado'] != "" ? filter_var($_POST['resultado']) : null;
        $medalha = $_POST['medalha'] != "" ? filter_var($_POST['medalha']) : null;

        $update = $pdo->prepare("UPDATE momento_esportivo.competicao_participante SET colocacao=:colocacao, resultado=:resultado, medalha=:medalha WHERE id_competicao_participante = :id_cp");
        $update->bindParam(":colocacao", $colocacao);
        $update->bindParam(":resultado", $resultado);
        $update->bindParam(":medalha", $medalha);
        $update->bindParam(":id_cp", $id_cp);
        $editado= $update->execute();

        if($editado){
            $_SESSION['resultado'] = "editado";
           header("location:../admin.php?pagina=listarCompeticaoParticipante&cat=$id_cat");  
        } else {
            echo "Erro ao editar Competição";
        }
    }

    if($_POST['acao'] == "excluir"){
        $id_cp = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

        $delete = $pdo->prepare("DELETE FROM momento_esportivo.competicao_participante WHERE id_competicao_participante = :id_cp");
        $delete->bindParam(":id_cp", $id_cp);
        $deletado = $delete->execute();

        if($deletado){
            $_SESSION['resultado'] = "excluido";
            header("location:../admin.php?pagina=listarCompeticaoParticipante&cat=$id_cat");  
        } else {
            echo "Erro ao excluir Participante da Competição";
        }
    }

    if($_POST['acao'] == "resultado_eq"){
        $id_comp = filter_var(decrypt($_POST['comp'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_cp1 = filter_var(decrypt($_POST['cp1'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id1 = filter_var(decrypt($_POST['eq1'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_cp2 = filter_var(decrypt($_POST['cp2'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id2 = filter_var(decrypt($_POST['eq2'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $resultado1 = filter_var($_POST['resul1']);
        $resultado2 = filter_var($_POST['resul2']);
        $vencedor = filter_var(decrypt($_POST['vencedor'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        if($vencedor == $id1){
            $colocacao1 = 1;
            $colocacao2 = null;
        } else {
            $colocacao1 = null;
            $colocacao2 = 1;
        }

        $update1 = $pdo->prepare("UPDATE momento_esportivo.competicao_participante SET resultado = :resultado1, colocacao = :colocacao1 WHERE id_competicao_participante = :id_cp1 AND id_competicao = :id_comp AND id_equipe = :id1");
        $update1->bindParam(":resultado1", $resultado1);
        $update1->bindParam(":id_comp", $id_comp);
        $update1->bindParam(":colocacao1", $colocacao1);
        $update1->bindParam(":id_cp1", $id_cp1);
        $update1->bindParam(":id1", $id1);
        $editado1 = $update1->execute();
        
        if($editado1){
            $update2 = $pdo->prepare("UPDATE momento_esportivo.competicao_participante SET resultado =:resultado2, colocacao = :colocacao2 WHERE id_competicao_participante = :id_cp2 AND id_competicao = :id_comp AND id_equipe = :id2");
            $update2->bindParam(":resultado2", $resultado2);
            $update2->bindParam(":id_comp", $id_comp);
            $update2->bindParam(":colocacao2", $colocacao2);
            $update2->bindParam(":id_cp2", $id_cp2);
            $update2->bindParam(":id2", $id2);
            $editado2 = $update2->execute();

            if($editado2){
                $_SESSION['resultado'] = "resultado";
                header("location:../admin.php?pagina=listarCompeticaoParticipante&cat=$id_cat");  
            } else {
                echo "Erro ao incluir o resultado da equipe 2";
            }

        }else {
            echo "Erro ao incluir o resultado da equipe 1";
        }
    }

    if($_POST['acao'] == "resultado_ind"){
        $id_comp = filter_var(decrypt($_POST['comp'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_cp1 = filter_var(decrypt($_POST['cp1'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_eq1 = filter_var(decrypt($_POST['eq1'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_c1 = filter_var(decrypt($_POST['c1'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_cp2 = filter_var(decrypt($_POST['cp2'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_eq2 = filter_var(decrypt($_POST['eq2'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $id_c2 = filter_var(decrypt($_POST['c2'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $resultado1 = filter_var($_POST['resul1']);
        $resultado2 = filter_var($_POST['resul2']);
        $vencedor = filter_var(decrypt($_POST['vencedor'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        if($vencedor == $id_c1){
            $colocacao1 = 1;
            $colocacao2 = null;
        } else {
            $colocacao1 = null;
            $colocacao2 = 1;
        }

        $update1 = $pdo->prepare("UPDATE momento_esportivo.competicao_participante SET resultado = :resultado1, colocacao = :colocacao1 WHERE id_competicao_participante = :id_cp1 AND id_competicao =:id_comp AND id_equipe = :id_eq1 AND id_competidor = :id_c1");
        $update1->bindParam(":resultado1", $resultado1);
        $update1->bindParam(":colocacao1", $colocacao1);
        $update1->bindParam(":id_cp1", $id_cp1);
        $update1->bindParam(":id_comp", $id_comp);
        $update1->bindParam(":id_eq1", $id_eq1);
        $update1->bindParam(":id_c1", $id_c1);
        $editado1 = $update1->execute();

        if($editado1){
            $update2 = $pdo->prepare("UPDATE momento_esportivo.competicao_participante SET resultado = :resultado2, colocacao = :colocacao2 WHERE id_competicao_participante = :id_cp2 AND id_competicao =:id_comp AND id_equipe = :id_eq2 AND id_competidor = :id_c2");
            $update2->bindParam(":resultado2", $resultado2);
            $update2->bindParam(":colocacao2", $colocacao2);
            $update2->bindParam(":id_cp2", $id_cp2);
            $update2->bindParam(":id_comp", $id_comp);
            $update2->bindParam(":id_eq2", $id_eq2);
            $update2->bindParam(":id_c2", $id_c2);
            $editado2 = $update2->execute();

            if($editado2){
                $_SESSION['resultado'] = "resultado";
                header("location:../admin.php?pagina=listarCompeticaoParticipante&cat=$id_cat");  
            } else {
                echo "Erro ao incluir o resultado do Participante 2";
            }

        } else {
            echo "Erro ao incluir resultado do Participante 1";
        }
    }
?>