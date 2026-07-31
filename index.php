<?php include ("config.php");  
$pagina = filter_input(INPUT_GET, 'pagina');

$ipUsuario = $_SERVER['REMOTE_ADDR'];
$permitirLogin = true;
if(preg_match('/^10\./', $ipUsuario) || preg_match('/^192\.168\./', $ipUsuario) || preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ipUsuario) || preg_match('/^127\./', $ipUsuario)){
    $permitirLogin = true;
}else {
    $permitirLogin = false;
}
//Carregando a imagem do logo correta
$logo = $pdo->prepare("SELECT logo FROM momento_esportivo.sobre WHERE id_sobre=1");
$logo->execute();
$logo = $logo->fetch();
$logo = $logo['logo'];

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <!--[if IE]>
            <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
            <![endif]-->
        <title>Sistema de Gestão Esportiva</title>
        <!-- BOOTSTRAP CORE STYLE  -->
        <link href="Libs/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <!-- FONT AWESOME STYLE  -->
        <link href="Libs/font-awesome/css/font-awesome.css" rel="stylesheet" />
        <!-- CUSTOM STYLE  -->
        <link href="Libs/style.css" rel="stylesheet" />
        <link rel="stylesheet" href="Libs/lightbox/css/lightbox.min.css">

    </head>
    <body>
        <div class="navbar navbar-inverse set-radius-zero" >
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="index.php">
                        <img class="img img-responsive" src="<?php echo $logo ?>" />
                    </a>

                </div>

                <div class="right-div">
                    <?php if($permitirLogin){ ?> <a href="?pagina=login" class="btn btn-danger pull-right">LOGIN</a> <?php } ?>
                </div>
            </div>
        </div>
        <!-- LOGO HEADER END-->
        <section class="menu-section">
            <div class="container">
                <div class="row ">
                    <div class="col-md-12">
                        <div class="navbar-collapse collapse ">
                            <ul id="menu-top" class="nav navbar-nav navbar-right">
                                <li><a href="index.php" <?php if (!(isset($pagina))) { ?> class="menu-top-active" <?php } ?> >HOME</a></li>
                                <li><a href="?pagina=quadroMedalha" <?php if ($pagina == 'quadroMedalha') { ?> class="menu-top-active" <?php } ?> >QUADRO MEDALHA</a></li>
                                <li><a href="?pagina=competicoes" <?php if ($pagina == 'competicoes') { ?> class="menu-top-active" <?php } ?> >COMPETIÇÕES</a></li>
                                <li><a href="?pagina=calendario" <?php if ($pagina == 'calendario') { ?> class="menu-top-active" <?php } ?> >CALENDÁRIO</a></li>
                                <li><a href="?pagina=mapas" <?php if ($pagina == 'mapas') { ?> class="menu-top-active" <?php } ?> >MAPAS</a></li>
                                <li><a href="?pagina=informativo" <?php if ($pagina == 'informativo') { ?> class="menu-top-active" <?php } ?> >INFORMATIVOS</a></li>
                                <li><a href="?pagina=galeria" <?php if ($pagina == 'galeria') { ?> class="menu-top-active" <?php } ?> >GALERIA DE FOTOS</a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- MENU SECTION END-->


        <div class="content-wrapper">
            <div class="container">


                <?php
                $permitidos = array('principal', 'competicoes','quadroMedalha' , 'calendario', 'mapas', 'informativo', 'galeria', 'login');

                if (isset($pagina) AND ( array_search($pagina, $permitidos) !== false)) {
                    $arquivo = $pagina;
                } else {
                    $arquivo = 'principal';
                }
                include ("paginas/" . $arquivo . ".php");
                ?>

            </div>
        </div>
        <!-- CONTENT-WRAPPER SECTION END-->

        <section class="footer-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        &copy; 2026 - Desenvolvido pela Divisão de Tecnologia e Segurança da Informação e Comunicações 
                    </div>
                </div>
            </div>
        </section>	



        <script src="Libs/jquery-2.0.3.js"></script>
        <script src="Libs/bootstrap/js/bootstrap.min.js"></script>
        <script src="Libs/custom.js"></script>

        <script src="Libs/lightbox/js/lightbox-plus-jquery.min.js"></script>

        <!-- Galeria -->
        <script>
            $(document).ready(function () {

                $(".filter-button").click(function () {
                    var value = $(this).attr('data-filter');

                    if (value == "all")
                    {
                        $('.filter').show('1000');
                    } else
                    {
                        $(".filter").not('.' + value).hide('3000');
                        $('.filter').filter('.' + value).show('3000');

                    }
                });

                if ($(".filter-button").removeClass("active")) {
                    $(this).removeClass("active");
                }
                $(this).addClass("active");

            });
        </script>