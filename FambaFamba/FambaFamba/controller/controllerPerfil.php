<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelPerfis.php");
include_once(__DIR__ . "/controllerLog.php");

function listarPerfil()
{
    global $conexao;
    $perfis = array();
    $sql = "select * from perfil order by nomePerfil";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $perfil = new Perfil($rs['idPerfil'], $rs['nomePerfil']);
            array_push($perfis, $perfil);
        }
    }
    return $perfis;
}


function criacaoPerfil($perfil)
{
    global $conexao;
    $nome = esc($perfil->getNomePerfil());
    $sql = "select * from perfil where nomePerfil='{$nome}'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return "O perfil ja existe";
    } else {
        $sql = "insert into perfil (nomePerfil) values ('{$nome}')";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            registarLog("Registou perfil " . $perfil->getNomePerfil());
            return "Perfil criado";
        } else
            return "Ocorreu um erro ao gravar os dados";
    }
}


function removerPerfil($idPerfil)
{
    global $conexao;
    $sql = "delete from perfil where idPerfil=" . (int) $idPerfil;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        registarLog("Removeu perfil");
        return "Perfil removido";
    } else
        return "Nao e possivel remover: ha utilizadores com este perfil";
}


function editarPerfil($perfil)
{
    global $conexao;
    $nome = esc($perfil->getNomePerfil());
    $id = (int) $perfil->getIdPerfil();
    $sql = "select * from perfil where nomePerfil='{$nome}' and idPerfil<>{$id}";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return "Ja existe outro perfil com esse nome";
    } else {
        $sql = "update perfil set nomePerfil='{$nome}' where idPerfil={$id}";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            registarLog("Editou perfil " . $perfil->getNomePerfil());
            return "Perfil actualizado";
        } else
            return "Ocorreu um erro ao editar o perfil";
    }
}


function encontraPerfil($nomePerfil)
{
    global $conexao;
    $nomePerfil = mysqli_real_escape_string($conexao, $nomePerfil);
    $sql = "select * from perfil where nomePerfil='" . $nomePerfil . "'";
    $result = mysqli_query($conexao, $sql);
    $rs = mysqli_fetch_assoc($result);
    if (!$rs) {
        return null;
    }
    return new Perfil($rs['idPerfil'], $rs['nomePerfil']);
}


function encontraPerfilPorId($idPerfil)
{
    global $conexao;
    $sql = "select * from perfil where idPerfil=" . (int) $idPerfil;
    $result = mysqli_query($conexao, $sql);
    $rs = mysqli_fetch_assoc($result);
    if (!$rs) {
        return null;
    }
    return new Perfil($rs['idPerfil'], $rs['nomePerfil']);
}


function pesquisarPerfil($pesquisa)
{
    global $conexao;
    $perfis = array();
    $pesquisa = mysqli_real_escape_string($conexao, $pesquisa);
    $sql = "select * from perfil where nomePerfil like '%{$pesquisa}%' order by nomePerfil";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $perfil = new Perfil($rs['idPerfil'], $rs['nomePerfil']);
            array_push($perfis, $perfil);
        }
    }
    return $perfis;
}


//PERMISSOES

function listarPermissoes()
{
    global $conexao;
    $permissoes = array();
    $sql = "select * from permissao order by codigoPermissao";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            array_push($permissoes, $rs);
        }
    }
    return $permissoes;
}


// Codigos das permissoes que um perfil tem
function permissoesDoPerfil($idPerfil)
{
    global $conexao;
    $codigos = array();
    $sql = "select codigoPermissao from perfil_permissao where idPerfil=" . (int) $idPerfil;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            array_push($codigos, $rs['codigoPermissao']);
        }
    }
    return $codigos;
}


// Substitui as permissoes do perfil pelas que foram marcadas.
// O Administrador geral nunca perde o acesso a pagina Perfis (para nao se bloquear a si proprio).
function gravarPermissoesPerfil($idPerfil, $codigos)
{
    global $conexao;
    $idPerfil = (int) $idPerfil;
    $perfil = encontraPerfilPorId($idPerfil);
    if ($perfil == null) {
        echo "Perfil nao encontrado";
        return;
    }

    if ($perfil->getNomePerfil() == "Administrador geral") {
        $result = mysqli_query($conexao, "select codigoPermissao from permissao where modulo='perfis'");
        while ($result && $rs = mysqli_fetch_assoc($result)) {
            array_push($codigos, $rs['codigoPermissao']);
        }
    }

    mysqli_begin_transaction($conexao);
    $ok = mysqli_query($conexao, "delete from perfil_permissao where idPerfil=" . $idPerfil);
    foreach (array_unique($codigos) as $codigo) {
        $ok = $ok && mysqli_query($conexao, "insert into perfil_permissao (idPerfil, codigoPermissao) values ({$idPerfil}, " . (int) $codigo . ")");
    }

    if ($ok) {
        mysqli_commit($conexao);
        echo "Permissoes do perfil " . $perfil->getNomePerfil() . " actualizadas";
        registarLog("Actualizou permissoes do perfil " . $perfil->getNomePerfil());
    } else {
        mysqli_rollback($conexao);
        echo "Ocorreu um erro ao gravar as permissoes: " . mysqli_error($conexao);
    }
}
