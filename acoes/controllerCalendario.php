<?php
ob_start();
require "../config.php";


if ($_POST['acao'] == 'cadastrar') { 

  $evento = filter_var($_POST['evento']);
  $data = filter_var($_POST['data']);
  $hora = filter_var($_POST['hora']);
  $local = filter_var($_POST['local']);
  $obs = isset($_POST['obs']) ? filter_var($_POST['obs']) : null;
  $cal = filter_var($_POST['cal']);
  $flag = $cal == "ev" ? 1 : 2;
    
  $insert = $pdo->prepare('INSERT INTO momento_esportivo.calendario (evento, data, hora, local, obs, flag) VALUES(:evento, :data, :hora, :local, :obs, :flag)');
  $insert->bindParam(':evento', $evento);
  $insert->bindParam(':data', $data);
  $insert->bindParam(':hora', $hora);
  $insert->bindParam(':local', $local);
  $insert->bindParam(':obs', $obs);
  $insert->bindParam(':flag', $flag);
  $inserido = $insert->execute();
  
  if ($inserido) { 
    $_SESSION['resultado'] = "cadastrado";
    header("location:../admin.php?pagina=listarCalendario&cal=$cal");
  } else {
    echo "Erro ao cadastrar Evento";
  }
	
}



if ($_POST['acao'] == 'editar') { 

  $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
  $evento = filter_var($_POST['evento']);
  $data = filter_var($_POST['data']);
  $hora = filter_var($_POST['hora']);
  $local = filter_var($_POST['local']);
  $obs = isset($_POST['obs']) ? filter_var($_POST['obs']) : null;
  $cal = filter_var($_POST['cal']);
  $flag = $cal == "ev" ? 1 : 2;
    
  $update = $pdo->prepare('UPDATE momento_esportivo.calendario SET evento = :evento, data = :data, hora = :hora, local = :local, obs = :obs, flag = :flag WHERE id_calendario = :id');
  $update->bindParam(':evento', $evento);
  $update->bindParam(':data', $data);
  $update->bindParam(':hora', $hora);
  $update->bindParam(':local', $local);
  $update->bindParam(':obs', $obs);
  $update->bindParam(':flag', $flag);
  $update->bindParam(':id', $id);
  $editado = $update->execute();
  
  if ($editado) { 
    $_SESSION['resultado'] = "editado";
    header("location:../admin.php?pagina=listarCalendario&cal=$cal");
  } else {

    echo "Erro ao editar o Evento";

  }	
}

if ($_POST['acao'] == 'excluir') { 

  $id = filter_var(decrypt($_POST['id'],$codificador), FILTER_SANITIZE_NUMBER_INT);
  $cal = filter_var($_POST['cal']);
    
  $delete = $pdo->prepare('DELETE FROM momento_esportivo.calendario WHERE id_calendario = :id');
  $delete->bindParam(':id', $id);
  $deletado = $delete->execute();
  
  if ($deletado) {
    $_SESSION['resultado'] = "excluido";
    
    header("location:../admin.php?pagina=listarCalendario&cal=$cal");

  } else {

    echo "Erro ao excluir o Evento";

  }

}

?>