<?php
$ipUsuario = $_SERVER['REMOTE_ADDR'];
if(!(preg_match('/^10\./', $ipUsuario) || preg_match('/^192\.168\./', $ipUsuario) || preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ipUsuario) || preg_match('/^127\./', $ipUsuario))){
   header("location:../index.php");
}
if (!isset($_SESSION))
    session_start();

if (isset($_SESSION['idUsuario']) && isset($_SESSION['usuario'])) {

    $sessionid = $_SESSION['idUsuario'];
    $perfil = $_SESSION['perfil'];
    
} else {


    session_unset();
    session_destroy();
    header("Location: login.php");
}

require "config.php";

//Verificando qual o usuário que está logado
$usuario_logado = $pdo->prepare("SELECT * FROM momento_esportivo.usuarios where id_usuario = :id");
$usuario_logado->bindParam(':id', $sessionid);
$usuario_logado->execute();
$linha_logado = $usuario_logado->fetch();

//Carregando a imagem do logo correta
$logo = $pdo->prepare("SELECT logo FROM momento_esportivo.sobre WHERE id_sobre=1");
$logo->execute();
$logo = $logo->fetch();
$logo = $logo['logo'];




if ($_SESSION['usuario'] != $linha_logado['usuario']) {

    session_unset();
    session_destroy();
    header("Location: login.php");
}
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
        <title>Administração - Sistema de Gestão Esportiva</title>
        <!-- BOOTSTRAP CORE STYLE  -->
        <link href="Libs/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
        <!-- FONT AWESOME STYLE  -->
        <link href="Libs/font-awesome/css/font-awesome.css" rel="stylesheet" />
        
        
        <link href="Libs/datatable/css/dataTables.bootstrap.css" rel="stylesheet" />
        <link href="Libs/datatable/css/dataTables.responsive.css" rel="stylesheet" />
        <link href="Libs/datatable/css/buttons.dataTables.min.css" rel="stylesheet" />
    
    <!-- Select 2 -->
    <link rel="stylesheet" href="Libs/select2/css/select2.css" />
    <link rel="stylesheet" href="Libs/select2/css/select2-bootstrap.css" />
    <link rel="stylesheet" href="Libs/lightbox/css/lightbox.min.css" />
    
    <!-- CUSTOM STYLE  -->
        <link href="Libs/style.css" rel="stylesheet" />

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
                    <a href="logout.php" class="btn btn-danger pull-right">DESCONECTAR</a>
                    <div><span class="glyphicon glyphicon-user" aria-hidden="true"></span> <?php echo $linha_logado['nome']; ?></div>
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
                                <?php if ($perfil!=3){ ?>
                                <li><a href="admin.php?pagina=formSobre&op=editar">EDITAR TELA INICIAL</a></li>
                                <?php } ?>

                                <?php if ($perfil==1){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">USUÁRIOS<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarUsuarios">LISTAR</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formUsuario&op=novo">CADASTRAR</a></li>
                                    </ul>
                                </li>
                                <?php } ?>

                                <?php if ($perfil!=2){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">EQUIPES<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarQuadroMedalha">LISTAR EQUIPES</a></li>
                                        <?php if ($perfil==1){ ?><li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formQuadroMedalha&op=novo">CADASTRAR EQUIPES</a></li> <?php } ?>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCompetidor">LISTAR COMPETIDORES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCompetidor&op=novo">CADASTRAR COMPETIDORES</a></li>
                                    </ul>
                                </li>
                                <?php } ?>

                                <?php if ($perfil!=2){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">COMPETIÇÕES<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCategoriaCompeticao">LISTAR CATEGORIAS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCategoriaCompeticao&op=novo">CADASTRAR CATEGORIAS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarModalidade">LISTAR MODALIDADES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formModalidade&op=novo">CADASTRAR MODALIDADES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCompeticao">LISTAR COMPETIÇÕES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCompeticao&op=novo">CADASTRAR COMPETIÇÕES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCompeticaoParticipante">PARTICIPANTES</a></li>
                                    </ul>
                                </li>
                                <?php } ?>
                                
                                <?php if ($perfil!=3){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">CALENDÁRIO<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCalendario&cal=ev">LISTAR EVENTOS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCalendario&op=novo&cal=ev">CADASTRAR EVENTOS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCalendario&cal=pr">LISTAR PREMIAÇÕES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCalendario&op=novo&cal=pr">CADASTRAR PREMIAÇÕES</a></li>
                                    </ul>
                                </li>
                                <?php } ?>

                                <?php if ($perfil!=3){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">MAPAS<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarMapas">LISTAR</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formMapas&op=novo">CADASTRAR</a></li>
                                    </ul>
                                </li>
                                <?php } ?>

                                <?php if ($perfil!=3){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">INFORMAÇÕES<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCategoriaInformativo">LISTAR CATEGORIA</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCategoriaInformativo&op=novo">CADASTRAR CATEGORIA</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarInformativo">LISTAR INFORMAÇÕES</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formInformativo&op=novo">CADASTRAR INFORMAÇÕES</a></li>
                                    </ul>
                                </li>
                                <?php } ?>
                                
                                <?php if ($perfil!=3){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">BANNERS<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCarrossel">LISTAR</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCarrossel&op=novo">CADASTRAR</a></li>
                                    </ul>
                                </li>
                                <?php } ?>

                                <?php if ($perfil!=3){ ?>
                                <li>
                                    <a href="#" class="dropdown-toggle" id="ddlmenuItem" data-toggle="dropdown">FOTOS<i class="fa fa-angle-down"></i></a>
                                    <ul class="dropdown-menu" role="menu" aria-labelledby="ddlmenuItem">
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarCategoriasFotos">LISTAR CATEGORIAS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formCategoriaFoto&op=novo">CADASTRAR CATEGORIA</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=listarFotos">LISTAR FOTOS</a></li>
                                        <li role="presentation"><a role="menuitem" tabindex="-1" href="admin.php?pagina=formFoto&op=novo">CADASTRAR FOTO</a></li>
                                    </ul>
                                </li>
                                <?php } ?>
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
                $pagina = filter_input(INPUT_GET, 'pagina');

                $permitidos = array('listarCarrossel', 'formCarrossel', 'listarUsuarios', 'formUsuario', 'listarCalendario', 'formCalendario', 'listarModalidade', 'formModalidade', 'listarCategoriaCompeticao', 'formCategoriaCompeticao', 'listarCompeticao', 'formCompeticao', 'listarCompeticaoParticipante', 'formCompeticaoParticipante','listarQuadroMedalha', 'formQuadroMedalha', 'listarCompetidor', 'formCompetidor', 'listarCategoriasFotos', 'formCategoriaFoto', 'listarFotos', 'formFoto', 'formSobre', 'formMapas', 'listarMapas', 'formCategoriaInformativo', 'listarCategoriaInformativo', 'formInformativo', 'listarInformativo');

                if (isset($pagina) AND ( array_search($pagina, $permitidos) !== false)) {
                    $arquivo = $pagina;
                } else {
                    $arquivo = 'listarUsuarios';
                }
                include ("paginas_admin/" . $arquivo . ".php");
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
        <script src="Libs/scripts.js"></script>
        <script src="Libs/custom.js"></script>

        <!-- DataTables JavaScript -->
        <script src="Libs/datatable/js/jquery.dataTables.min.js"></script>
        <script src="Libs/datatable/js/dataTables.bootstrap.min.js"></script>
        <script src="Libs/datatable/js/date-eu.js"></script>
        
        
        
        <!-- DataTables Normal -->
        <script>
            $(document).ready(function () {
                $('#tabela').DataTable({
                    "oLanguage": {
                        "sLengthMenu": "Mostrar _MENU_ registros por página",
                        "sZeroRecords": "Nenhum registro encontrado",
                        "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registro(s)",
                        "sInfoEmpty": "Mostrando 0 a 0 de 0 registros",
                        "sInfoFiltered": "(filtrado de _MAX_ registros)",
                        "sSearch": "Filtrar: ",
                        "oPaginate": {
                            "sFirst": "Início",
                            "sPrevious": "Anterior",
                            "sNext": "Próximo",
                            "sLast": "Último"
                        }
                    },
                    "order": [[0, "desc"]],
                    "aaSorting": [],
                    "columnDefs": [
                        {"sType": "num-html", "aTargets": [0]}
                    ],

                    responsive: true
                });
            });
        </script>
        
        <!-- Select 2 -->
    <script src="Libs/select2/js/select2.js"></script>
    <script>
	$( ".select2" ).select2( { placeholder: "Selecione um Registro", maximumSelectionSize: 6 } );
    </script>