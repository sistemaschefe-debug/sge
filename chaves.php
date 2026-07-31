<?php
if (!isset($_SESSION)) session_start();

// Função para encriptar daddos//////////////////////
function gerarChaves() {

    $configuracao = array(//'encrypt_key'       => true,
        'private_key_type' => OPENSSL_KEYTYPE_RSA,
        'digest_alg' => 'sha512',
        'private_key_bits' => 2048
    );

    $chaves = openssl_pkey_new($configuracao);

    openssl_pkey_export($chaves, $chavePrivada);

    $detalhesDasChaves = openssl_pkey_get_details($chaves);
    $chavePublica = $detalhesDasChaves["key"];

    $_SESSION['chavePrivada'] = $chavePrivada;
    $_SESSION['chavePublica'] = $chavePublica;
}

function encriptar($dadosDecriptados) {

    openssl_public_encrypt($dadosDecriptados, $dadosEncriptados, $_SESSION['chavePublica']); //, OPENSSL_PKCS1_PADDING);
    return $dadosEncriptados;
}

function decriptar($dadosEncriptados) {

    openssl_private_decrypt(base64_decode($dadosEncriptados), $dadosDecriptados, $_SESSION['chavePrivada']); //, OPENSSL_PKCS1_PADDING);       
    return $dadosDecriptados;
}
// Fim da Função encriptar//////////////////////////

?>
