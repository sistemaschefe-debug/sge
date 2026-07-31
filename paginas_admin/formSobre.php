<script type="text/javascript" src="Libs/tinymce/tinymce.min.js"></script>
<script type="text/javascript" src="Libs/tinymce/langs/pt_BR.js"></script>
<script type="text/javascript">
    tinymce.init({
        file_picker_callback: elFinderBrowser,
        entity_encoding: "raw",
        selector: "textarea",
        extended_valid_elements: 'img[class=img-responsive center-block|src|border=0|alt|title|width|height]',
        theme : "modern",
        menubar: false,
        plugins: [
            "lists link image code",
            "wordcount",
            "media table",
            "paste"
        ],        
        paste_as_text: true,
        relative_urls: false,
        remove_script_host: false,
        toolbar1: "undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media | table | code",
        image_advtab: true
    });

    function elFinderBrowser(callback, value, meta) {
        tinymce.activeEditor.windowManager.open({
            file: 'Libs/elFinder-2.1.25/elfinder.php', // use an absolute path!
            title: 'Envio de Arquivos',
            width: 900,
            height: 450,
            resizable: true
        }, {
            oninsert: function (file, fm) {
                var url, reg, info;

                // URL normalization
                url = file.url;
                reg = /\/[^/]+?\/\.\.\//;
                while (url.match(reg)) {
                    url = url.replace(reg, '/');
                }

                // Make file info
                info = file.name + ' (' + fm.formatSize(file.size) + ')';

                // Provide file and text for the link dialog
                if (meta.filetype == 'file') {
                    callback(url, {text: info, title: info});
                }

                // Provide image and alt text for the image dialog
                if (meta.filetype == 'image') {
                    callback(url, {alt: info});
                }

                // Provide alternative source and posted for the media dialog
                if (meta.filetype == 'media') {
                    callback(url);
                }
            }
        });
        return false;
    }
</script>

<?php 

$op = $_GET['op'];  

if ($op == "editar") { 
$consulta = $pdo->query("SELECT * FROM momento_esportivo.sobre WHERE id_sobre = 1");
$linha = $consulta->fetch(PDO::FETCH_ASSOC);

$sobre = $linha['sobre'];
$logo = $linha['logo'];
?>
<?php
	if (isset($_SESSION['resultado'])) {
?>
<div class="alert alert-info" role="alert">
<?php if ($_SESSION['resultado'] == "editado") { ?>
Sobre Nós Editado com Sucesso
<?php } ?><button type="button" class="close" data-dismiss="alert" aria-label="Close">
  <span aria-hidden="true">&times;</span>
</button></div>
<?php 
unset($_SESSION['resultado']);
} ?>

<form class="form-horizontal" method="post" action="acoes/controllerSobre.php" enctype="multipart/form-data">
<div class="alert alert-success" role="alert">Editando a Página Inicial</div>


  <div class="form-group">
    <div class="col-sm-12">
      <center><img src="<?php echo $logo ?>" class="img-responsive img-thumbnail"></center>
    </div>
  </div>
  <div class="form-group">
    <div class="col-sm-12">
	  <label for="logo">Logo do Evento(deve ser uma imagem em formato PNG ou GIF com tamnho de 300X60)</label>
      <input type="file" name="logo" accept="image/x-png, image/gif, image/jpeg" class="form-control">
    </div>
  </div>

  <div class="form-group">
    <div class="col-sm-12">
	  <label for="sobre">Texto </label>
      <textarea name="sobre" rows="15"><?php echo $sobre; ?></textarea>
    </div>
  </div>
  
  <input name="id" type="hidden" id="id" value="<?php echo $linha['id_sobre']; ?>"/>
  <input name="acao" type="hidden" id="acao" value="editar"/>
  <div class="form-group">
    <div class="col-sm-12">
      <button type="submit" class="btn btn-primary">Salvar</button>
    </div>
  </div>
</form>

<?php } ?>