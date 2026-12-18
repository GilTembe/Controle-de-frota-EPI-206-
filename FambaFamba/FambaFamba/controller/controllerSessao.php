<?php

include_once(__DIR__ . "/controllerLogin.php");

function prefixoPasta()
{
    return (basename(dirname($_SERVER['SCRIPT_NAME'])) == 'motorista') ? '../' : '';
}
function semCache()
{
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: 0");
}

function irParaLogin()
{
    header('Location: ' . prefixoPasta() . 'login.php');
    exit;
}

// Usar no topo de cada pagina protegida
function exigirLogin()
{
    global $sessao;
    semCache();

    if (!$sessao->esta_logado()) {
        irParaLogin();
    }

    // Quem ainda tem a palavra-passe padrao so pode ver o primeiro acesso
    if (!empty($_SESSION['mudarSenha']) && basename($_SERVER['SCRIPT_NAME']) != 'primeiro-acesso.php') {
        header('Location: ' . prefixoPasta() . 'primeiro-acesso.php');
        exit;
    }
}
function exigirAdmin()
{
    exigirLogin();
    if ($_SESSION['perfil'] == 'Motorista') {
        header('Location: ' . prefixoPasta() . 'motorista/minhas-viagens.php');
        exit;
    }
}

function exigirMotorista()
{
    exigirLogin();
    if ($_SESSION['perfil'] != 'Motorista') {
        header('Location: ' . prefixoPasta() . 'dashboard.php');
        exit;
    }
}

function temPermissao($modulo, $accao)
{
    global $conexao;
    static $chaves = null;

    if ($chaves === null) {
        $chaves = array();
        $idPerfil = (int) ($_SESSION['idPerfil'] ?? 0);
        $sql = "select p.modulo, p.accao
                from perfil_permissao pp
                join permissao p on p.codigoPermissao = pp.codigoPermissao
                where pp.idPerfil=" . $idPerfil;
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            while ($rs = mysqli_fetch_assoc($result)) {
                array_push($chaves, $rs['modulo'] . '.' . $rs['accao']);
            }
        }
    }
    return in_array($modulo . '.' . $accao, $chaves);
}

function urlInicial()
{
    return prefixoPasta() . paginaInicial();
}

function semPermissao()
{

    if (basename($_SERVER['SCRIPT_NAME']) == basename(paginaInicial())) {
        http_response_code(403);
        die('<p style="font-family:sans-serif;padding:24px">Não tem permissão para ver esta página. '
            . '<a href="' . prefixoPasta() . 'logout.php">Sair</a></p>');
    }
    avisar('Não tem permissão para essa operação');
    header('Location: ' . urlInicial());
    exit;
}
function exigirPermissao($modulo, $accao)
{
    if (prefixoPasta() == '../') {
        exigirMotorista();
    } else {
        exigirAdmin();
    }

    if (!temPermissao($modulo, $accao)) {
        semPermissao();
    }
}
