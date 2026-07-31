<?php
	class Redimensiona{
		public function Redimensionar($imagem, $largura, $pasta){
			
			$name = uniqid('img_') . '.' . pathinfo($imagem['name'], PATHINFO_EXTENSION);
			
			if ($imagem['type']=="image/jpeg"){
				$img = imagecreatefromjpeg($imagem['tmp_name']);
			}else if ($imagem['type']=="image/gif"){
				$img = imagecreatefromgif($imagem['tmp_name']);
			}else if ($imagem['type']=="image/png"){
				$img = imagecreatefrompng($imagem['tmp_name']);
			}
			$x   = imagesx($img);
			$y   = imagesy($img);
			$autura = ($largura * $y)/$x;
			
			$nova = imagecreatetruecolor($largura, $autura);
			imagecopyresampled($nova, $img, 0, 0, 0, 0, $largura, $autura, $x, $y);
			
			if ($imagem['type']=="image/jpeg"){
				$local="$pasta/$name";
				imagejpeg($nova, $local);
			}else if ($imagem['type']=="image/gif"){
				$local="$pasta/$name";
				imagejpeg($nova, $local);
			}else if ($imagem['type']=="image/png"){
				$local="$pasta/$name";
				imagejpeg($nova, $local);
			}		
			
			imagedestroy($img);
			imagedestroy($nova);	
			
			return $local;
		}

		//Funão Utilizada para manter a transparência do logo e redimencionar o mesmo
		public function RedimensionarLogo($imagem, $pasta){
			
			$name = "logo.png";
			$larguraFinal = 300;
			$alturaFinal = 60;
			
			if ($imagem['type']=="image/jpeg"){
				$img = imagecreatefromjpeg($imagem['tmp_name']);
			}else if ($imagem['type']=="image/gif"){
				$img = imagecreatefromgif($imagem['tmp_name']);
			}else if ($imagem['type']=="image/png"){
				$img = imagecreatefrompng($imagem['tmp_name']);
			} else {
				die ("Tipo de imagem não suportado.");
			}

			if (!$img){
				die("Erro ao criar a imagem.");
			}
			$larguraOriginal = imagesx($img);
			$alturaOriginal  = imagesy($img);

			$proporcaoOriginal = $larguraOriginal / $alturaOriginal;
			$proporcaoFinal = $larguraFinal / $alturaFinal;

			if($proporcaoOriginal > $proporcaoFinal){
				$novaLargura = $larguraFinal;
				$novaAltura = $larguraFinal / $proporcaoOriginal;
			} else {
				$novaAltura = $alturaFinal;
				$novaLargura = $alturaFinal * $proporcaoOriginal;
			}

			$x   = ($larguraFinal - $novaLargura)/2;
			$y   = ($alturaFinal - $novaAltura)/2;
			
			$canvas = imagecreatetruecolor($larguraFinal, $alturaFinal);
			
			imagealphablending($canvas, false);
			imagesavealpha($canvas, true);
			$transparente = imagecolorallocatealpha($canvas, 0,0,0,127);
			imagefilledrectangle($canvas, 0, 0, $larguraFinal, $alturaFinal, $transparente);

			imagecopyresampled($canvas, $img, $x, $y, 0, 0, $novaLargura, $novaAltura, $larguraOriginal, $alturaOriginal);
			
			if ($imagem['type']=="image/gif"){
				$local="$pasta/$name";
				imagegif($canvas, $local);
			}else if ($imagem['type']=="image/png"){
				$local="$pasta/$name";
				imagepng($canvas, $local);
			}		
			
			imagedestroy($img);
			imagedestroy($canvas);	
			
			return $local;
		}

		//Usado para redimencionar as imagens do carrossel da página inicial
		public function RedimencionarBanner($imagem, $pasta){

			$larguraFinal = 758;
			$alturaFinal = 426;

			$tipo = $imagem['type'];

			if($tipo == 'image/jpeg' || $tipo == 'image/jpg'){
				$img = imagecreatefromjpeg($imagem['tmp_name']);
			} elseif($tipo == 'image/png'){
				$img = imagecreatefrompng($imagem['tmp_name']);
			} elseif($tipo == 'image/gif'){
				$img = imagecreatefromgif($imagem['tmp_name']);
			} else{
				return false;
			}

			if(!$img){
				return false;
			}

			$larguraOriginal = imagesx($img);
			$alturaOriginal = imagesy($img);

			$proprocaoOriginal = $larguraOriginal/$alturaOriginal;
			$proporcaoFinal = $larguraFinal/$alturaFinal;

			if ($proprocaoOriginal > $proporcaoFinal){
				//imagem mais larga corta as laterias
				$novaAlturaCrop = $alturaOriginal;
				$novaLarguraCrop = $alturaOriginal * $proporcaoFinal;
				$origemX = ($larguraOriginal - $novaLarguraCrop) / 2;
				$origemY = 0;
			} else {
				//imagem mais alta corta o topo e a base
				$novaLarguraCrop = $larguraOriginal;
				$novaAlturaCrop = $larguraOriginal / $proporcaoFinal;
				$origemX = 0;
				$origemY = ($alturaOriginal - $novaAlturaCrop) / 2;
			}

			

			$novaImagem = imagecreatetruecolor($larguraFinal, $alturaFinal);
			imagecopyresampled($novaImagem, $img, 0, 0, (int)$origemX, (int)$origemY, $larguraFinal, $alturaFinal, (int)$novaLarguraCrop, (int)$novaAlturaCrop);

			$ext = strtolower(pathinfo($pasta, PATHINFO_EXTENSION));

			if($ext == 'jpg' || $ext =='jpeg'){
				imagejpeg($novaImagem, $pasta, 90);
			}elseif($ext == 'png'){
				imagepng($novaImagem, $pasta);
			}elseif($ext == 'gif'){
				imagegif($novaImagem, $pasta);
			}else{
				imagedestroy($img);
				imagedestroy($novaImagem);

				return false;

			}

			imagedestroy($img);
			imagedestroy($novaImagem);

			return true;
		}
		
		public function RedimensionarMapa($imagem, $pasta){

		$larguraMaxima = 1920;

		$tipo = $imagem['type'];

		if ($tipo == 'image/jpeg' || $tipo == 'image/jpg') {
			$img = imagecreatefromjpeg($imagem['tmp_name']);
			$extensao = 'jpg';
		} elseif ($tipo == 'image/png') {
			$img = imagecreatefrompng($imagem['tmp_name']);
			$extensao = 'png';
		} elseif ($tipo == 'image/gif') {
			$img = imagecreatefromgif($imagem['tmp_name']);
			$extensao = 'gif';
		} else {
			return false;
		}

		if (!$img) {
			return false;
		}

		$larguraOriginal = imagesx($img);
		$alturaOriginal  = imagesy($img);

		// Mantém proporção, sem cortar a imagem
		if ($larguraOriginal > $larguraMaxima) {
			$larguraFinal = $larguraMaxima;
			$alturaFinal = ($larguraFinal * $alturaOriginal) / $larguraOriginal;
		} else {
			// Se a imagem já for menor que 1920px, mantém o tamanho original
			$larguraFinal = $larguraOriginal;
			$alturaFinal = $alturaOriginal;
		}

		$larguraFinal = (int) $larguraFinal;
		$alturaFinal  = (int) $alturaFinal;

		$novaImagem = imagecreatetruecolor($larguraFinal, $alturaFinal);

		// Mantém transparência para PNG/GIF
		if ($extensao == 'png' || $extensao == 'gif') {
			imagealphablending($novaImagem, false);
			imagesavealpha($novaImagem, true);
			$transparente = imagecolorallocatealpha($novaImagem, 0, 0, 0, 127);
			imagefilledrectangle($novaImagem, 0, 0, $larguraFinal, $alturaFinal, $transparente);
		}

		imagecopyresampled(
			$novaImagem,
			$img,
			0,
			0,
			0,
			0,
			$larguraFinal,
			$alturaFinal,
			$larguraOriginal,
			$alturaOriginal
		);

		$nomeArquivo = pathinfo($imagem['name'], PATHINFO_FILENAME);
		$nomeArquivo = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nomeArquivo);
		$nomeArquivo = $nomeArquivo . '_' . time() . '.' . $extensao;

		$local = $pasta . '/' . $nomeArquivo;

		if ($extensao == 'jpg') {
			imagejpeg($novaImagem, $local, 90);
		} elseif ($extensao == 'png') {
			imagepng($novaImagem, $local);
		} elseif ($extensao == 'gif') {
			imagegif($novaImagem, $local);
		}

		imagedestroy($img);
		imagedestroy($novaImagem);

		return $local;
		}
	}
?>