<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelUtilizador.php");
include_once(__DIR__ . "/controllerLog.php");

function listarUtilizadores()
{
    global $conexao;
    $utilizadores = array();
    $sql = "select u.*, p.nomePerfil
            from utilizador u
            join perfil p on p.idPerfil = u.idPerfil
            order by u.nome";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $utilizador = new Utilizador($rs['idUtilizador'], $rs['nome'], $rs['bi'], $rs['dataNascimento'], $rs['endereco'], $rs['email'], $rs['username'], $rs['idPerfil'], $rs['nomePerfil']);
            array_push($utilizadores, $utilizador);
        }
    }
    return $utilizadores;
}


// Usada para encher o campo "Motorista" com utilizadores do perfil Motorista
function listarPorPerfil($nomePerfil)
{
    global $conexao;
    $utilizadores = array();
    $nomePerfil = esc($nomePerfil);
    $sql = "select u.*, p.nomePerfil
            from utilizador u
            join perfil p on p.idPerfil = u.idPerfil
            where p.nomePerfil='{$nomePerfil}'
            order by u.nome";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $utilizador = new Utilizador($rs['idUtilizador'], $rs['nome'], $rs['bi'], $rs['dataNascimento'], $rs['endereco'], $rs['email'], $rs['username'], $rs['idPerfil'], $rs['nomePerfil']);
            array_push($utilizadores, $utilizador);
        }
    }
    return $utilizadores;
}


function listarPerfis()
{
    global $conexao;
    $perfis = array();
    $sql = "select * from perfil order by idPerfil";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            array_push($perfis, $rs);
        }
    }
    return $perfis;
}


// Novo utilizador entra com a palavra-passe 12345678 e tem de a mudar no primeiro acesso
function cadastrarUtilizador($utilizador)
{
    global $conexao;
    $nome = esc($utilizador->getNome());
    $bi = esc($utilizador->getBi());
    $endereco = esc($utilizador->getEndereco());
    $email = esc($utilizador->getEmail());
    $username = esc($utilizador->getUsername());
    $idPerfil = (int) $utilizador->getIdPerfil();

    $sql = "select * from utilizador where email='{$email}' or username='{$username}'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Ja existe um utilizador com esse e-mail ou nome de utilizador";
    } else {
        $senhaEncriptada = password_hash("12345678", PASSWORD_DEFAULT);
        $nascimento = $utilizador->getDataNascimento() ? "'" . esc($utilizador->getDataNascimento()) . "'" : "null";
        $sql = "insert into utilizador (nome, bi, dataNascimento, endereco, email, username, senha, idPerfil, mudarSenha) values ('{$nome}', '{$bi}', {$nascimento}, '{$endereco}', '{$email}', '{$username}', '{$senhaEncriptada}', {$idPerfil}, 1)";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            echo "Utilizador inserido";
            registarLog("Registou utilizador " . $utilizador->getUsername());
        } else {
            echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
        }
    }
}


function removerUtilizador($idUtilizador)
{
    global $conexao;
    $idUtilizador = (int) $idUtilizador;
    if (isset($_SESSION['idUtilizador']) && $idUtilizador == $_SESSION['idUtilizador']) {
        echo "Nao pode remover o seu proprio utilizador";
        return;
    }
    $sql = "delete from utilizador where idUtilizador=" . $idUtilizador;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Utilizador removido";
        registarLog("Removeu utilizador");
    } else {
        echo "Nao e possivel remover: o utilizador esta associado a um motorista";
    }
}


function editarUtilizador($utilizador)
{
    global $conexao;
    $id = (int) $utilizador->getIdUtilizador();
    $nome = esc($utilizador->getNome());
    $bi = esc($utilizador->getBi());
    $endereco = esc($utilizador->getEndereco());
    $email = esc($utilizador->getEmail());
    $username = esc($utilizador->getUsername());
    $idPerfil = (int) $utilizador->getIdPerfil();

    $sql = "select * from utilizador where (email='{$email}' or username='{$username}') and idUtilizador<>{$id}";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Ja existe um utilizador com esse e-mail ou nome de utilizador";
    } else {
        $nascimento = $utilizador->getDataNascimento() ? "'" . esc($utilizador->getDataNascimento()) . "'" : "null";
        $sql = "update utilizador set nome='{$nome}', bi='{$bi}', dataNascimento={$nascimento}, endereco='{$endereco}', email='{$email}', username='{$username}', idPerfil={$idPerfil} where idUtilizador={$id}";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            echo "Utilizador actualizado";
            registarLog("Editou utilizador " . $utilizador->getUsername());
        } else {
            echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
        }
    }
}


function encontraUtilizador($id)
{
    global $conexao;
    $sql = "select u.*, p.nomePerfil
            from utilizador u
            join perfil p on p.idPerfil = u.idPerfil
            where u.idUtilizador=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Utilizador($rs['idUtilizador'], $rs['nome'], $rs['bi'], $rs['dataNascimento'], $rs['endereco'], $rs['email'], $rs['username'], $rs['idPerfil'], $rs['nomePerfil']);
    }

    return null;
}


function pesquisarUtilizador($pesquisa)
{
    global $conexao;
    $utilizadores = array();
    $pesquisa = esc($pesquisa);
    $sql = "select u.*, p.nomePerfil
            from utilizador u
            join perfil p on p.idPerfil = u.idPerfil
            where u.nome like '%{$pesquisa}%'
               or u.bi like '%{$pesquisa}%'
               or u.email like '%{$pesquisa}%'
               or u.username like '%{$pesquisa}%'
               or p.nomePerfil like '%{$pesquisa}%'
            order by u.nome";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $utilizador = new Utilizador($rs['idUtilizador'], $rs['nome'], $rs['bi'], $rs['dataNascimento'], $rs['endereco'], $rs['email'], $rs['username'], $rs['idPerfil'], $rs['nomePerfil']);
            array_push($utilizadores, $utilizador);
        }
    }
    return $utilizadores;
}
