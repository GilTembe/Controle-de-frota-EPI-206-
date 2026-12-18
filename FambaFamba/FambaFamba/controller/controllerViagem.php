<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelViagens.php");
include_once(__DIR__ . "/controllerLog.php");

function listarViagens()
{
    global $conexao;
    $viagens = array();
    $sql = "select t.*, v.matricula, u.nome as nomeMotorista
            from viagem t
            join veiculo v on v.idVeiculo = t.idVeiculo
            join motorista m on m.idMotorista = t.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            order by t.dataInicio desc, t.idViagem desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $viagem = new Viagem($rs['idViagem'], $rs['origem'], $rs['destino'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataInicio'], $rs['kmInicial'], $rs['kmFinal']);
            array_push($viagens, $viagem);
        }
    }
    return $viagens;
}


// Viagens de um motorista (area do motorista)
function listarViagensDoMotorista($idMotorista)
{
    global $conexao;
    $viagens = array();
    $sql = "select t.*, v.matricula, u.nome as nomeMotorista
            from viagem t
            join veiculo v on v.idVeiculo = t.idVeiculo
            join motorista m on m.idMotorista = t.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where t.idMotorista=" . (int) $idMotorista . "
            order by t.dataInicio desc, t.idViagem desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $viagem = new Viagem($rs['idViagem'], $rs['origem'], $rs['destino'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataInicio'], $rs['kmInicial'], $rs['kmFinal']);
            array_push($viagens, $viagem);
        }
    }
    return $viagens;
}


function cadastrarViagem($viagem)
{
    global $conexao;
    $origem = esc($viagem->getOrigem());
    $destino = esc($viagem->getDestino());
    $dataInicio = esc($viagem->getDataInicio());
    $kmInicial = ($viagem->getKmInicial() !== "" && $viagem->getKmInicial() !== null) ? (int) $viagem->getKmInicial() : "null";

    $sql = "insert into viagem (origem, destino, idVeiculo, idMotorista, dataInicio, kmInicial) values ('{$origem}', '{$destino}', " . (int) $viagem->getIdVeiculo() . ", " . (int) $viagem->getIdMotorista() . ", '{$dataInicio}', {$kmInicial})";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Viagem inserida";
        registarLog("Registou viagem " . $viagem->getOrigem() . " - " . $viagem->getDestino());
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}


function editarViagem($viagem)
{
    global $conexao;
    $origem = esc($viagem->getOrigem());
    $destino = esc($viagem->getDestino());
    $dataInicio = esc($viagem->getDataInicio());
    $kmInicial = ($viagem->getKmInicial() !== "" && $viagem->getKmInicial() !== null) ? (int) $viagem->getKmInicial() : "null";

    $sql = "update viagem set origem='{$origem}', destino='{$destino}', idVeiculo=" . (int) $viagem->getIdVeiculo() . ", idMotorista=" . (int) $viagem->getIdMotorista() . ", dataInicio='{$dataInicio}', kmInicial={$kmInicial} where idViagem=" . (int) $viagem->getIdViagem();
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Viagem actualizada";
        registarLog("Editou viagem");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}


// Modal "Concluir viagem": grava o km final e actualiza a quilometragem do veiculo
function concluirViagem($idViagem, $kmFinal)
{
    global $conexao;
    $viagem = encontraViagem($idViagem);

    if ($viagem == null) {
        echo "Viagem nao encontrada";
        return;
    }
    if ($kmFinal === "" || $kmFinal === null || !is_numeric($kmFinal)) {
        echo "Indique o km final";
        return;
    }
    $kmFinal = (int) $kmFinal;
    if ($viagem->getKmInicial() !== null && $kmFinal < (int) $viagem->getKmInicial()) {
        echo "O km final nao pode ser menor que o km inicial";
        return;
    }

    $sql = "update viagem set kmFinal={$kmFinal} where idViagem=" . (int) $idViagem;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        mysqli_query($conexao, "update veiculo set quilometragem={$kmFinal} where idVeiculo=" . (int) $viagem->getIdVeiculo());
        echo "Viagem concluida";
        registarLog("Concluiu viagem");
    } else {
        echo "Ocorreu um erro ao concluir a viagem: " . mysqli_error($conexao);
    }
}


function removerViagem($idViagem)
{
    global $conexao;
    $sql = "delete from viagem where idViagem=" . (int) $idViagem;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Viagem removida";
        registarLog("Removeu viagem");
    } else {
        echo "Ocorreu um erro ao remover a viagem: " . mysqli_error($conexao);
    }
}


function encontraViagem($id)
{
    global $conexao;
    $sql = "select t.*, v.matricula, u.nome as nomeMotorista
            from viagem t
            join veiculo v on v.idVeiculo = t.idVeiculo
            join motorista m on m.idMotorista = t.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where t.idViagem=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Viagem($rs['idViagem'], $rs['origem'], $rs['destino'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataInicio'], $rs['kmInicial'], $rs['kmFinal']);
    }

    return null;
}


function pesquisarViagem($pesquisa)
{
    global $conexao;
    $viagens = array();
    $pesquisa = esc($pesquisa);
    $sql = "select t.*, v.matricula, u.nome as nomeMotorista
            from viagem t
            join veiculo v on v.idVeiculo = t.idVeiculo
            join motorista m on m.idMotorista = t.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where t.origem like '%{$pesquisa}%'
               or t.destino like '%{$pesquisa}%'
               or v.matricula like '%{$pesquisa}%'
               or u.nome like '%{$pesquisa}%'
               or t.dataInicio like '%{$pesquisa}%'
            order by t.dataInicio desc, t.idViagem desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $viagem = new Viagem($rs['idViagem'], $rs['origem'], $rs['destino'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataInicio'], $rs['kmInicial'], $rs['kmFinal']);
            array_push($viagens, $viagem);
        }
    }
    return $viagens;
}


// Viagens que ja tem km inicial mas ainda nao foram concluidas
function contarViagensEmCurso()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from viagem where kmInicial is not null and kmFinal is null");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}

// controller/controllerViagem.php
function contarViagens()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from viagem");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}
