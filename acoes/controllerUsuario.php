<?php
if (!isset($_SESSION)) session_start();
require "../config.php";

function Convert_Data_Port_Ingl($data_nasc){
    $conv1 = explode("/",$data_nasc);
    $conv2 = array_reverse($conv1);
    $saidata = implode("-",$conv2);
    return $saidata;
}


if ($_POST['acao'] == 'cadastrar') { 

$nome = filter_var($_POST['nome']);
$usuario = filter_var($_POST['usuario']);
$senha = sha1($_POST['senha']);
$perfil = filter_var($_POST['perfil']);


  $consulta = $pdo->prepare('SELECT * FROM momento_esportivo.usuarios WHERE usuario = :usuario');
  $consulta->bindParam(':usuario', $usuario);
  $consulta->execute();
  $totalResults = $consulta->rowCount();
  
  if ($totalResults > 0) {
	  echo "<center>Já existe um usuário com esse nome de usuário cadastrado. Escolha outro nome de usuário.<center>";
  } else {

  

    
  $insert = $pdo->prepare('INSERT INTO momento_esportivo.usuarios (nome,usuario,senha,perfil) VALUES(:nome,:usuario,:senha,:perfil)');

// Adiciona os dados para serem executados na sentença
  $insert->bindParam(':nome', $nome);
  $insert->bindParam(':usuario', $usuario);
  $insert->bindParam(':senha', $senha);
  $insert->bindParam(':perfil', $perfil);
  $insert->execute();
  
  $_SESSION['resultado'] = "cadastrado";
  
  header("location:../admin.php?pagina=listarUsuarios");


  
  }  
}


if ($_POST['acao'] == 'editar') { 

$id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
$nome = filter_var($_POST['nome']);
$usuario = filter_var($_POST['usuario']);
try {
    
  $update = $pdo->prepare('UPDATE momento_esportivo.usuarios SET nome = :nome, usuario = :usuario WHERE id_usuario = :id');

// Adiciona os dados para serem executados na sentença
  $update->bindParam(':nome', $nome);
  $update->bindParam(':usuario', $usuario);
  $update->bindParam(':id', $id);
  $update->execute();
  
  $_SESSION['resultado'] = "editado";
  
  header("location:../admin.php?pagina=listarUsuarios");

} catch(PDOException $e) {

  echo 'Erro: ' . $e->getMessage();

}
	

}

if ($_POST['acao'] == 'editar_senha') { 

$id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);
$senha = sha1($_POST['senha']);

try {
    
  $update = $pdo->prepare('UPDATE momento_esportivo.usuarios SET senha = :senha WHERE id_usuario = :id');

// Adiciona os dados para serem executados na sentença
  $update->bindParam(':senha', $senha);
  $update->bindParam(':id', $id);
  $update->execute();
  
  $_SESSION['resultado'] = "editado";
  
  header("location:../admin.php?pagina=listarUsuarios");

} catch(PDOException $e) {

  echo 'Erro: ' . $e->getMessage();

}

}

if ($_POST['acao'] == 'excluir') { 

$id = filter_var($_POST['id'], FILTER_SANITIZE_NUMBER_INT);

try {
    
  $delete = $pdo->prepare('DELETE FROM momento_esportivo.usuarios WHERE id_usuario = :id');
  $delete->bindParam(':id', $id);
  $delete->execute();
  
  $_SESSION['resultado'] = "excluido";
  
  header("location:../admin.php?pagina=listarUsuarios");

} catch(PDOException $e) {

  echo 'Erro: ' . $e->getMessage();

}

}

?>