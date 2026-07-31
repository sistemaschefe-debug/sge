<?php
require "../config.php";
require "Redimensiona.php";

function retirar_acentos($string){
     $string = preg_replace("[^a-zA-Z0-9_.]", "", strtr($string, "áàãâéêíóôõúüçÁÀÃÂÉÊÍÓÔÕÚÜÇ() ", "aaaaeeiooouucAAAAEEIOOOUUC___"));
     return $string;
}


if ($_POST['acao'] == 'editar') {

  $pasta = "../imagens/inicial";
  $pasta2 = "imagens/inicial";

  $id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
  $sobre = filter_var($_POST['sobre']);
  

  //Verifica se a extensão é valida e salva o Logo novo no sistema
  if(isset($_FILES['logo']) && strlen($_FILES['logo']['name']) > 0 ){
    $extensoes = array('png', 'gif');
    $img = explode('.', $_FILES['logo']['name']);
	  $extensao = strtolower(end($img));

    if (array_search($extensao, $extensoes) === false) {

      echo "<SCRIPT LANGUAGE='JavaScript'>
        window.alert('O sistema aceita apenas imagens GIF e PNG!!!')
        window.location.href='../admin.php?pagina=formSobre&op=editar';
        </SCRIPT>";
	
      exit;	
    } else {
	
      $imagem = $_FILES['logo'];
      $name = $imagem["name"];	
      $redim = new Redimensiona();
      $src=$redim->RedimensionarLogo($imagem, $pasta);
      
      $_SESSION['resultado'] = "editado";
      
      

    }
  }
  	 
  $update = $pdo->prepare('UPDATE momento_esportivo.sobre SET sobre = :sobre WHERE id_sobre = :id');
  $update->bindParam(':sobre', $sobre);
  $update->bindParam(':id', $id);
  $update->execute();
  
  $_SESSION['resultado'] = "editado";
	
header("location:../admin.php?pagina=formSobre&op=editar");

}