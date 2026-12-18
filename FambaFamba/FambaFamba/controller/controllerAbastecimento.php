<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelAbastecimento.php");
include_once(__DIR__ . "/controllerLog.php");

function listarAbastecimentos()
{
    global $conexao;
    $abastecimentos = array();
    $sql = "select a.*, v.matricula, u.nome as nomeMotorista
            from abastecimento a
            join veiculo v on v.idVeiculo = a.idVeiculo
            join motorista m on m.idMotorista = a.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            order by a.dataAbastecimento desc, a.idAbastecimento desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $abastecimento = new Abastecimento($rs['idAbastecimento'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataAbastecimento'], $rs['litros'], $rs['custo'], $rs['posto']);
            array_push($abastecimentos, $abastecimento);
        }
    }
    return $abastecimentos;
}


// Abastecimentos de um motorista (area do motorista)
function listarAbastecimentosDoMotorista($idMotorista)
{
    global $conexao;
    $abastecimentos = array();
    $sql = "select a.*, v.matricula, u.nome as nomeMotorista
            from abastecimento a
            join veiculo v on v.idVeiculo = a.idVeiculo
            join motorista m on m.idMotorista = a.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where a.idMotorista=" . (int) $idMotorista . "
            order by a.dataAbastecimento desc, a.idAbastecimento desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $abastecimento = new Abastecimento($rs['idAbastecimento'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataAbastecimento'], $rs['litros'], $rs['custo'], $rs['posto']);
            array_push($abastecimentos, $abastecimento);
        }
    }
    return $abastecimentos;
}


function cadastrarAbastecimento($abastecimento)
{
    global $conexao;
    $data = esc($abastecimento->getDataAbastecimento());
    $litros = (float) $abastecimento->getLitros();
    $custo = (float) $abastecimento->getCusto();
    $posto = esc($abastecimento->getPosto());

    if ($litros <= 0 || $custo <= 0) {
        echo "Indique os litros e o custo";
        return;
    }

    $sql = "insert into abastecimento (idVeiculo, idMotorista, dataAbastecimento, litros, custo, posto) values (" . (int) $abastecimento->getIdVeiculo() . ", " . (int) $abastecimento->getIdMotorista() . ", '{$data}', {$litros}, {$custo}, '{$posto}')";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Abastecimento inserido";
        registarLog("Registou abastecimento");
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}


function removerAbastecimento($idAbastecimento)
{
    global $conexao;
    $sql = "delete from abastecimento where idAbastecimento=" . (int) $idAbastecimento;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Abastecimento removido";
        registarLog("Removeu abastecimento");
    } else {
        echo "Ocorreu um erro ao remover o abastecimento: " . mysqli_error($conexao);
    }
}


function editarAbastecimento($abastecimento)
{
    global $conexao;
    $data = esc($abastecimento->getDataAbastecimento());
    $litros = (float) $abastecimento->getLitros();
    $custo = (float) $abastecimento->getCusto();
    $posto = esc($abastecimento->getPosto());

    if ($litros <= 0 || $custo <= 0) {
        echo "Indique os litros e o custo";
        return;
    }

    $sql = "update abastecimento set idVeiculo=" . (int) $abastecimento->getIdVeiculo() . ", idMotorista=" . (int) $abastecimento->getIdMotorista() . ", dataAbastecimento='{$data}', litros={$litros}, custo={$custo}, posto='{$posto}' where idAbastecimento=" . (int) $abastecimento->getIdAbastecimento();
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Abastecimento actualizado";
        registarLog("Editou abastecimento");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}


function encontraAbastecimento($id)
{
    global $conexao;
    $sql = "select a.*, v.matricula, u.nome as nomeMotorista
            from abastecimento a
            join veiculo v on v.idVeiculo = a.idVeiculo
            join motorista m on m.idMotorista = a.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where a.idAbastecimento=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Abastecimento($rs['idAbastecimento'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataAbastecimento'], $rs['litros'], $rs['custo'], $rs['posto']);
    }

    return null;
}


function pesquisarAbastecimento($pesquisa)
{
    global $conexao;
    $abastecimentos = array();
    $pesquisa = esc($pesquisa);
    $sql = "select a.*, v.matricula, u.nome as nomeMotorista
            from abastecimento a
            join veiculo v on v.idVeiculo = a.idVeiculo
            join motorista m on m.idMotorista = a.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where v.matricula like '%{$pesquisa}%'
               or u.nome like '%{$pesquisa}%'
               or a.posto like '%{$pesquisa}%'
               or a.dataAbastecimento like '%{$pesquisa}%'
            order by a.dataAbastecimento desc, a.idAbastecimento desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $abastecimento = new Abastecimento($rs['idAbastecimento'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataAbastecimento'], $rs['litros'], $rs['custo'], $rs['posto']);
            array_push($abastecimentos, $abastecimento);
        }
    }
    return $abastecimentos;
}


// controller/controllerAbastecimento.php
function contarAbastecimentos()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from abastecimento");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}