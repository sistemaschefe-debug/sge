<?php
require('../config.php');
require('../chaves.php');

// Verifica se houve POST e se o usuário ou a senha são vazio(s)
if (!empty($_POST) AND (empty($_POST['usuario2']) OR empty($_POST['senha2']))) {
	header("Location: ../login_invalido.php"); exit;
}

$usuario = decriptar($_POST['usuario2']);
$senha = sha1(decriptar($_POST['senha2']));

//echo $usuario."<br>".$_POST['usuario2']."<br>";
//echo $senha."<br>".$_POST['senha2'];



// Validação do usuário/senha digitados
	
    $consulta = $pdo->prepare("SELECT * FROM momento_esportivo.usuarios WHERE usuario = :usuario AND senha = :senha LIMIT 1;");
	$consulta->bindParam(':usuario', $usuario);
	$consulta->bindParam(':senha', $senha);
	$consulta->execute();

if ($consulta->rowCount() != 1) {
	// Mensagem de erro quando os dados são inválidos e/ou o usuário não foi encontrado
	header("Location: ../login_invalido.php"); exit;
} else {
	// Salva os dados encontados na variável $resultado
	$resultado = $consulta->fetch();

	
	// Salva os dados encontrados na sessão
	$_SESSION['idUsuario'] = $resultado['id_usuario'];
	$_SESSION['usuario'] = $resultado['usuario'];
	$_SESSION['perfil'] = $resultado['perfil'];
	
// Redireciona o usuario simples
header("Location: ../admin.php"); exit;
	
}


?>