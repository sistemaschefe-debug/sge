<?php
require "../config.php";

function retirar_acentos($string){
     $string = preg_replace("[^a-zA-Z0-9_.]", "", strtr($string, "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ() ", "aaaaeeiooouucAAAAEEIOOOUUC___"));
     return $string;
}

if ($_POST['acao'] == 'cadastrar') { 

  include_once ("Redimensiona.php");

  $pasta = "../imagens/galeria";
  $pasta2 = "imagens/galeria";

  //se existir o arquivo 
  if(isset($_FILES['arquivo'])){ 
  
    $extensoes = array('jpg', 'jpeg', 'png', 'gif');
    $img = explode('.', $_FILES['arquivo']['name']);
    $extensao = strtolower(end($img));
    if (array_search($extensao, $extensoes) === false) {

      echo "  <SCRIPT LANGUAGE='JavaScript'>
                window.alert('O sistema aceita apenas imagens!!!')
                window.location.href='../admin.php?pagina=listarFotos';
            </SCRIPT>";
    
      exit;	

    } else {
	
      $imagem = $_FILES['arquivo'];
      $name = $imagem["name"];	
      $redim = new Redimensiona();
      $src=$redim->Redimensionar($imagem, 500, $pasta);
        

      
      
      $local2 = "$pasta2/$name";
      $titulo = filter_var($_POST['titulo']);
      $categoria = filter_var($_POST['categoria']);
      
      
      $insert = $pdo->prepare('INSERT INTO momento_esportivo.fotos (cod_categoria_foto,titulo,foto) VALUES (:categoria,:titulo,:foto)');
      $insert->bindParam(':categoria', $categoria);
      $insert->bindParam(':titulo', $titulo);
      $insert->bindParam(':foto', $local2);
      $inserido = $insert->execute();
          
      if($inserido){
        $_SESSION['resultado'] = "cadastrado";

        header("location:../admin.php?pagina=listarFotos");
      } else {
        echo "Ocorreu um erro ao Cadastrar uma nova Foto";
      }
    }
  }
}



if ($_POST['acao'] == 'editar') { 

  //se existir o arquivo 
  if(!empty($_FILES['arquivo']['name'])){ 
  
    $extensoes = array('jpg', 'jpeg', 'png', 'gif');
    $img = explode('.', $_FILES['arquivo']['name']);
    $extensao = strtolower(end($img));
    if (array_search($extensao, $extensoes) === false) {

      echo "  <SCRIPT LANGUAGE='JavaScript'>
                window.alert('O sistema aceita apenas imagens!!!')
                window.location.href='../admin.php?pagina=listarFotos';
              </SCRIPT>";
    
      exit;	

    } else {
    
      include_once ("Redimensiona.php");

      $pasta = "../imagens/galeria";
      $pasta2 = "imagens/galeria";
    
      $imagem = $_FILES['arquivo'];
      $name = $imagem["name"];	
      $redim = new Redimensiona();
      $src=$redim->Redimensionar($imagem, 500, "../imagens/galeria");
    
    
      $arquivo = "../" . $_POST['imagem'];
      echo unlink($arquivo);		
      
      $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
      $local2 = "$pasta2/$name";
      $titulo = filter_var($_POST['titulo']);
      $categoria = filter_var($_POST['categoria']);
      
      
      $update = $pdo->prepare('UPDATE momento_esportivo.fotos SET cod_categoria_foto = :categoria, titulo = :titulo, foto = :foto WHERE id_foto = :id');
      $update->bindParam(':categoria', $categoria);
      $update->bindParam(':titulo', $titulo);
      $update->bindParam(':foto', $local2);
      $update->bindParam(':id', $id);
      $atualizado = $update->execute();
      
      if($atualizado){
        $_SESSION['resultado'] = "editado";
      
        header("location:../admin.php?pagina=listarFotos");
      } else {
        echo "Ocorreu um erro ao editar a foto!";
      }
    }
  //Se não existir o arquivo
  } else {

    $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
    $titulo = filter_var($_POST['titulo']);
    $categoria = filter_var($_POST['categoria']);
    
    $update = $pdo->prepare('UPDATE momento_esportivo.fotos SET cod_categoria_foto = :categoria, titulo = :titulo WHERE id_foto = :id');
    $update->bindParam(':categoria', $categoria);
    $update->bindParam(':titulo', $titulo);
    $update->bindParam(':id', $id);
    $atualizado = $update->execute();
      
    if($atualizado){
      $_SESSION['resultado'] = "editado";
      
      header("location:../admin.php?pagina=listarFotos");
    } else {
      echo "Ocorreu um erro ao editar a foto!";
    }
  }
}


if ($_POST['acao'] == 'excluir') {

  $arquivo = "../" . $_POST['imagem'];
  echo unlink($arquivo);		
  		
  
  $id = filter_var(decrypt($_POST['id'], $codificador), FILTER_SANITIZE_NUMBER_INT);
  
	 
  $delete = $pdo->prepare('DELETE FROM momento_esportivo.fotos WHERE id_foto = :id');
  $delete->bindParam(':id', $id);
  $excluido = $delete->execute();
  
  if($excluido){
    $_SESSION['resultado'] = "excluido";
  
    header("location:../admin.php?pagina=listarFotos");
  } else {
    echo "Ocorreu um erro ao Excluir a Foto!";
  }
}