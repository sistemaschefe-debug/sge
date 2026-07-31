<?php
ob_start();
require "../config.php";


if ($_POST['acao'] == 'cadastrar') { 

$titulo = filter_var($_POST['titulo']);
    
  $insert = $pdo->prepare('INSERT INTO momento_esportivo.categoria_fotos (titulo_categoria_foto) VALUES(:titulo)');
  $insert->bindParam(':titulo', $titulo);
  $inserido = $insert->execute();
  
if ($inserido) {
	  
  $_SESSION['resultado'] = "cadastrado";
  
  header("location:../admin.php?pagina=listarCategoriasFotos");

} else {

  echo "Erro ao inserir a Categoria de Foto";

}
	
}



if ($_POST['acao'] == 'editar') { 

$id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
$titulo = filter_var($_POST['titulo']);
    
  $update = $pdo->prepare('UPDATE momento_esportivo.categoria_fotos SET titulo_categoria_foto = :titulo WHERE id_categoria_foto = :id');
  $update->bindParam(':titulo', $titulo);
  $update->bindParam(':id', $id);
  $editado = $update->execute();
  
if ($editado) {
  
  $_SESSION['resultado'] = "editado";
  
  header("location:../admin.php?pagina=listarCategoriasFotos");

} else {

  echo "Erro ao editar a categoria";

}
	

}


if ($_POST['acao'] == 'excluir') { 

$id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);

    
  $delete = $pdo->prepare('DELETE FROM momento_esportivo.categoria_fotos WHERE id_categoria_foto = :id');
  $delete->bindParam(':id', $id);
  $deletado = $delete->execute();
  
  if ($deletado) {
  $_SESSION['resultado'] = "excluido";
  
  header("location:../admin.php?pagina=listarCategoriasFotos");

} else {

  echo "Erro ao deletar a Categoria";

}

}


?>