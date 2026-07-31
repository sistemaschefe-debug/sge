<?php
require "../config.php";
require_once "Redimensiona.php";

function retirar_acentos($string){
     $string = preg_replace("[^a-zA-Z0-9_.]", "", strtr($string, "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ() ", "aaaaeeiooouucAAAAEEIOOOUUC___"));
     return $string;
}

if ($_POST['acao'] == 'cadastrar') { 
  //se existir o arquivo 
  if(isset($_FILES['arquivo'])){ 
  
    $extensoes = array('jpg', 'jpeg', 'png', 'gif');
    $img = explode('.', $_FILES['arquivo']['name']);
    $numero = rand(1,999);
    $palavra = retirar_acentos($img['0']);
    $nome_final = $palavra . $numero . '.' . $img['1'];	
    $extensao = strtolower(end($img));
  
    if (array_search($extensao, $extensoes) === false) {

      echo "<SCRIPT LANGUAGE='JavaScript'>
          window.alert('O sistema aceita apenas imagens!!!')
          window.location.href='../admin.php?pagina=formCarrossel&op=novo';
          </SCRIPT>";
        
      exit;	

    } else {
      $pasta = "../imagens/carrossel/";
      $pasta2 = "imagens/carrossel";
      $name = $nome_final;

      $redim = new Redimensiona();
      $src=$redim->RedimencionarBanner($_FILES['arquivo'], $pasta.$name);

      if ($src) {
    
        $local2 = "$pasta2/$name";
        $titulo = isset($_POST['titulo']) ? filter_var($_POST['titulo']) : null;
        $descricao = isset($_POST['descricao']) ? filter_var($_POST['descricao']) : null;
        
        $insert = $pdo->prepare('INSERT INTO momento_esportivo.carrossel (imagem_carrossel, titulo, descricao) VALUES (:foto, :titulo, :descricao)');
        $insert->bindParam(':foto', $local2);
        $insert->bindParam(':titulo', $titulo);
        $insert->bindParam(':descricao', $descricao);
        $inserido = $insert->execute();
        
        if($inserido){
          $_SESSION['resultado'] = "cadastrado";
        
          header("location:../admin.php?pagina=listarCarrossel");

        } else {
          echo "Não foi possível enviar o arquivo, tente novamente\n $src";
        }	
      }
    }
  }
}



if ($_POST['acao'] == 'editar') { 

  //se existir o arquivo 
  if(!empty($_FILES['arquivo']['name'])){ 
  
    $extensoes = array('jpg', 'jpeg', 'png', 'gif');
    $img = explode('.', $_FILES['arquivo']['name']);
    $numero = rand(1,999);
    $palavra = retirar_acentos($img['0']);
    $nome_final = $palavra . $numero . '.' . $img['1'];	
    $extensao = strtolower(end($img));
    if (array_search($extensao, $extensoes) === false) {

      echo "<SCRIPT LANGUAGE='JavaScript'>
        window.alert('O sistema aceita apenas imagens!!!')
        window.location.href='../admin.php?pagina=listarCarrossel';
        </SCRIPT>";
    
      exit;	

    } else {
      $pasta = "../imagens/carrossel/";
      $pasta2 = "imagens/carrossel";
      $name = $nome_final;

      $redim = new Redimensiona();
      $src=$redim->RedimencionarBanner($_FILES['arquivo'], $pasta.$name);

      if ($src) {
    
        $arquivo = "../" . $_POST['foto'];
        echo unlink($arquivo);		
    
        $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
        $local2 = "$pasta2/$name";
        $titulo = isset($_POST['titulo']) ? filter_var($_POST['titulo']) : null;
        $descricao = isset($_POST['descricao']) ? filter_var($_POST['descricao']) : null;
        
        $update = $pdo->prepare('UPDATE momento_esportivo.carrossel SET imagem_carrossel = :foto, titulo = :titulo, descricao = :descricao WHERE id_carrossel = :id');
        $update->bindParam(':foto', $local2);
        $update->bindParam(':id', $id);
        $update->bindParam(':titulo', $titulo);
        $update->bindParam(':descricao', $descricao);
        $editado = $update->execute();
        
        if($editado){
          $_SESSION['resultado'] = "editado";
        
          header("location:../admin.php?pagina=listarCarrossel");
        
        } else {
          echo "Não foi possível enviar o arquivo, tente novamente";
        }	

      }
    }

  //Se não existir arquivo
  } else {
    
    $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
    $titulo = isset($_POST['titulo']) ? filter_var($_POST['titulo']) : null;
    $descricao = isset($_POST['descricao']) ? filter_var($_POST['descricao']) : null;

    $update = $pdo->prepare('UPDATE momento_esportivo.carrossel SET titulo = :titulo, descricao = :descricao WHERE id_carrossel = :id');
    $update->bindParam(':id', $id);
    $update->bindParam(':titulo', $titulo);
    $update->bindParam(':descricao', $descricao);
    $editado = $update->execute();
  
    if($editado){
      $_SESSION['resultado'] = "editado";
    
      header("location:../admin.php?pagina=listarCarrossel");
  
    } else {
      echo "Não foi possível enviar o arquivo, tente novamente";
    }	

  }

}

if ($_POST['acao'] == 'excluir') {

  $arquivo = "../" . $_POST['foto'];
  echo unlink($arquivo);		
  
  $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
  	 
  $delete = $pdo->prepare('DELETE FROM momento_esportivo.carrossel WHERE id_carrossel = :id');
  $delete->bindParam(':id', $id);
  $delete->execute();
  
  $_SESSION['resultado'] = "excluido";
  
  header("location:../admin.php?pagina=listarCarrossel");
}