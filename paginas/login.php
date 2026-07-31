<?php
session_regenerate_id();
require_once('chaves.php');

if (!isset($_SESSION['chavePublica'])) {
    gerarChaves();
}
?>
<style type="text/css">
    body {
        background-color: #f5f5f5;  
    }  
    .formulario {
        max-width: 300px;
        padding: 19px 29px 29px;
        margin: 0 auto 20px;
        background-color: #fff;
        border: 1px solid #e5e5e5;
        border-top-left-radius:15px 15px;
        border-top-right-radius:15px 15px;
        border-bottom-left-radius:15px 15px;
        border-bottom-right-radius:15px 15px;
        -webkit-border-radius: 15px;
        -moz-border-radius: 15px;
        -border-radius: 15px;
    }  
</style>

<script type="text/javascript" src="Libs/jsencrypt.min.js"></script>

<script type="text/javascript">

    function encriptar(dados) {

        chave = '<?php echo str_replace(array("\r", "\n"), "", $_SESSION['chavePublica']); ?>';

        algoritmo = new JSEncrypt({default_key_size: 2048});
        algoritmo.setPublicKey(chave);

        dadosEncriptados = algoritmo.encrypt(dados);

        return dadosEncriptados;

    }

    function encriptarCampos() {
        document.getElementById('usuario2').value = encriptar(document.getElementById('usuario').value);
        document.getElementById('usuario').value = "";
        document.getElementById('senha2').value = encriptar(document.getElementById('senha').value);
        document.getElementById('senha').value = "";
    }
</script>

<form class="formulario" action="acoes/validacao.php" method="post" onsubmit="javascript: encriptarCampos();">
    <div align="center"><h4><b>AUTENTICAÇÃO</b></h4></div>
    <div class="form-group">
        <input type="text" maxlength="100" name="usuario" id="usuario" class="form-control" placeholder="Usuário">
        <input type="hidden" name="usuario2" id="usuario2" />
    </div>
    <div class="form-group">
        <input type="password" name="senha" id="senha" maxlength="100" class="form-control" placeholder="Senha">
        <input type="hidden" name="senha2" id="senha2" />
    </div>
    <input type="hidden" name="acao" value="acessar" />
    <button type="submit" class="btn btn-danger btn-lg btn-block">Entrar</button>
</form>