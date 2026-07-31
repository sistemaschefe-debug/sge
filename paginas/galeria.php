		<?php
		
		$consulta_cat = $pdo->query("Select * from momento_esportivo.categoria_fotos ORDER BY id_categoria_foto ASC");
		
		$consulta_foto = $pdo->query("Select * from momento_esportivo.fotos
									  INNER JOIN momento_esportivo.categoria_fotos ON id_categoria_foto = cod_categoria_foto
									  ORDER BY id_foto ASC");
		
		?>
		
		<div class="alert alert-success" role="alert"><b>Galeria de Fotos</b></div>
	
	    
        

        <div align="center">
            <button class="btn btn-default filter-button" data-filter="all">Todas</button>
            <?php
			while ($linha_cat = $consulta_cat->fetch(PDO::FETCH_ASSOC)) { ?>
			<button class="btn btn-default filter-button" data-filter="<?php echo $linha_cat['titulo_categoria_foto']; ?>"><?php echo $linha_cat['titulo_categoria_foto']; ?></button>
            <?php } ?>
        </div>
        <br/>


			<?php
			while ($linha_foto = $consulta_foto->fetch(PDO::FETCH_ASSOC)) { ?>
            <div class="gallery_product col-lg-3 col-md-4 col-sm-6 col-xs-12 filter <?php echo $linha_foto['titulo_categoria_foto']; ?>">
			<a class="example-image-link" href="<?php echo $linha_foto['foto']; ?>" data-lightbox="example-set" data-title="<?php echo $linha_foto['titulo']; ?>"><img class="example-image img-responsive img-thumbnail" src="<?php echo $linha_foto['foto']; ?>" alt=""/></a>
            </div>
			<?php } ?>

        