<?php
require "../../config.php";

$sessionid = $_SESSION['idUsuario'];	

if (isset($sessionid)) {

if(!is_dir("../../imagens/noticias/repositorio/".$sessionid)) {
mkdir("../../imagens/noticias/repositorio/".$sessionid);
}   

?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Gerenciamento de Arquivos</title>
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2" />
      
		
		<link rel="stylesheet" type="text/css" href="../../Libs/elFinder-2.1.25/css/elfinder.min.css">
		<link rel="stylesheet" type="text/css" href="../../Libs/elFinder-2.1.25/css/theme.css">
		<link rel="stylesheet" type="text/css" href="../../Libs/elFinder-2.1.25/css/jquery-ui.css">
      
		<script src="../../Libs/elFinder-2.1.25/js/jquery-git.min.js"></script>
		<script src="../../Libs/elFinder-2.1.25/js/jquery-ui-git.js"></script>
		<script src="../../Libs/elFinder-2.1.25/js/elfinder.full.js"></script>
		
		<script type="text/javascript" src="../../Libs/elFinder-2.1.25/js/i18n/elfinder.pt_BR.js"></script>
    
    <!--<script src="//code.jquery.com/jquery-migrate-git.js"></script>-->

		<script type="text/javascript" charset="utf-8">
			$(document).ready(function() {
				var myCommands = elFinder.prototype._options.commands;
				if ($.inArray('*', myCommands) !== 0) {
					myCommands = Object.keys(elFinder.prototype.commands);
				}
				var disabled = ['fullscreen'];
				$.each(disabled, function(i, cmd) {
					(idx = $.inArray(cmd, myCommands)) !== -1 && myCommands.splice(idx,1);
				});
				var elf = $('#elfinder').elfinder({
					url : '../../Libs/elFinder-2.1.25/php/connector2.php',
					lang: 'pt_BR',
					height : $(window).height(),
					resizable: false,
					commands : myCommands,
                                        getFileCallback : function(file, fm) {
        // pass selected file data to TinyMCE
        parent.tinymce.activeEditor.windowManager.getParams().oninsert(file, fm);
        // close popup window
        parent.tinymce.activeEditor.windowManager.close();
    }
				}).elfinder('instance');
				var resizeTimer;
				$(window).resize(function() {
					resizeTimer && clearTimeout(resizeTimer);
					if (! $('#elfinder').hasClass('elfinder-fullscreen')) {
						resizeTimer = setTimeout(function() {
							var h = parseInt($(window).height());
							if (h != parseInt($('#elfinder').height())) {
								elf.resize('100%', h);
							}
						}, 200);
					}
				});
			});
		</script>
	</head>
	<body style="margin:0; padding:0;">
		<div id="elfinder" style="width:100%; height:100%; border:none;"></div>
	</body>
</html>

<?php } else { echo "O diretório solicitado não existe ou o usuário não possui permissão para visualizar o conteúdo."; } ?>