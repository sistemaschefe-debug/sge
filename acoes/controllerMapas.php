<?php
    require "../config.php";

    function retirar_acentos($string){
        $string = preg_replace("[^a-zA-Z0-9_.]", "", strtr($string, "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ() ", "aaaaeeiooouucAAAAEEIOOOUUC___"));
        return $string;
    }

    if ($_POST['acao'] == 'cadastrar'){
        include_once ("Redimensiona.php");

        $pasta="../imagens/mapas";
        $pasta2="imagens/mapas";

        //se existir o arquivo
        if (isset($_FILES['mapa'])){

            $extensoes = array('jpg', 'jpeg', 'png', 'gif');
            $img = explode('.',$_FILES['mapa']['name']);
            $extensao = strtolower(end($img));
            if (array_search($extensao, $extensoes) === false){
                echo "  <SCRIPT LANGUAGE='JavaScript'>
                            window.alert('O sistema aceita apenas imagens!!!')
                            window.location.href='../admin.php?pagina=listarMapas';
                        </SCRIPT>";
                exit;

            } else {
                $mapa = $_FILES['mapa'];
                
                $redim = new Redimensiona();
                $src = $redim->RedimensionarMapa($mapa, $pasta);

                $local2 = str_replace("../", "", $src);
                $titulo = filter_var($_POST['titulo']);

                $insert = $pdo->prepare("INSERT INTO momento_esportivo.mapas (titulo, mapa) VALUES (:titulo, :mapa)");
                $insert->bindParam(':titulo', $titulo);
                $insert->bindParam(':mapa', $local2);
                $inserido = $insert->execute();

                if($inserido){
                    $_SESSION['resultado'] = "cadastrado";
      
                    header("location:../admin.php?pagina=listarMapas");
                } else {
                    echo "Ocorreu um erro ao Cadastrar um novo Mapa.";
                }
            }
        }
    }

    if($_POST['acao'] == 'editar'){

        $pasta = "../imagens/mapas";
        $pasta2 = "imagens/mapas";

        $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
        $titulo = filter_var($_POST['titulo']);

        //Se exisitr uma imagem nova
        if(!empty($_FILES['mapa']['name'])){
            $extensoes = array('jpg', 'jpeg', 'png', 'gif');
            $img = explode('.',$_FILES['mapa']['name']);
            $extensao = strtolower(end($img));
            if (array_search($extensao, $extensoes) === false){
                echo "  <SCRIPT LANGUAGE='JavaScript'>
                            window.alert('O sistema aceita apenas imagens!!!')
                            window.location.href='../admin.php?pagina=listarMapas';
                        </SCRIPT>";
                exit;

            } else {
                include_once("Redimensiona.php");

                $mapa = $_FILES['mapa'];

                $redim = new Redimensiona();
                $src = $redim->RedimensionarMapa($mapa,$pasta);

                $deletar = $_POST['imagem'];
                echo unlink($deletar);

                

                $update = $pdo->prepare("UPDATE momento_esportivo.mapas SET mapa =:mapa, titulo = :titulo WHERE id_mapa = :id");
                $update->bindParam(':mapa', $src);
                $update->bindParam(':titulo', $titulo);
                $update->bindParam(':id', $id);
                $atualizado = $update->execute();

                if($atualizado){
                    $_SESSION['resultado'] = "editado";

                    header("location:../admin.php?pagina=listarMapas");
                } else {
                    echo "Ocorreu um erro ao editar o Mapa";
                }
            }
        } else {
            $update = $pdo->prepare("UPDATE momento_esportivo.mapas SET titulo = :titulo WHERE id_mapa = :id");
            $update->bindParam(':titulo', $titulo);
            $update->bindParam('id', $id);
            $atualizado = $update->execute();

            if($atualizado){
                $_SESSION['resultado'] = "editado";

                header("location:../admin.php?pagina=listarMapas");
            } else {
                echo "Ocorreu um erro ao editar o Mapa";
            }
        }
    }

    if($_POST['acao'] == 'excluir'){
        $deletar = $_POST['imagem'];
        echo unlink($deletar);

        $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

        $delete = $pdo->prepare("DELETE FROM momento_esportivo.mapas WHERE id_mapa = :id");
        $delete->bindParam(':id', $id);
        $excluido = $delete->execute();

        if($excluido){
            $_SESSION['resultado'] = "excluido";

            header("location:../admin.php?pagina=listarMapas");
        } else {
            echo "Ocorreu um erro ao excluir o Mapa!";
        }
    }
?>