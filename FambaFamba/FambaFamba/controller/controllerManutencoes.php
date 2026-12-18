<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelManutencoes.php");
include_once(__DIR__ . "/controllerLog.php");

function listarManutencoes()
{
    global $conexao;
    $manutencoes = array();
    $sql = "select mt.*, v.matricula
            from manutencao mt
            join veiculo v on v.idVeiculo = mt.idVeiculo
            order by mt.dataPrevista";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $manutencao = new Manutencao($rs['idManutencao'], $rs['idVeiculo'], $rs['matricula'], $rs['tipo'], $rs['descricao'], $rs['dataPrevista'], $rs['dataExecucao'], $rs['custo'], $rs['observacoes'], $rs['estado']);
            array_push($manutencoes, $manutencao);
        }
    }
    return $manutencoes;
}


// Agendar manutencao (entra sempre com o estado Agendada)
function cadastrarManutencao($manutencao)
{
    global $conexao;
    $tipo = esc($manutencao->getTipo());
    $descricao = esc($manutencao->getDescricao());
    $dataPrevista = esc($manutencao->getDataPrevista());

    $sql = "insert into manutencao (idVeiculo, tipo, descricao, dataPrevista, estado) values (" . (int) $manutencao->getIdVeiculo() . ", '{$tipo}', '{$descricao}', '{$dataPrevista}', 'Agendada')";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Manutencao agendada";
        registarLog("Agendou manutencao");
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}


// So se pode editar uma manutencao que ainda esta agendada
function editarManutencao($manutencao)
{
    global $conexao;
    $tipo = esc($manutencao->getTipo());
    $descricao = esc($manutencao->getDescricao());
    $dataPrevista = esc($manutencao->getDataPrevista());

    $sql = "update manutencao set idVeiculo=" . (int) $manutencao->getIdVeiculo() . ", tipo='{$tipo}', descricao='{$descricao}', dataPrevista='{$dataPrevista}' where idManutencao=" . (int) $manutencao->getIdManutencao() . " and estado='Agendada'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_affected_rows($conexao) >= 0) {
        echo "Manutencao actualizada";
        registarLog("Editou manutencao");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}


// Modal "Efectuar manutencao": regista execucao, custo e observacoes e conclui
function efectuarManutencao($manutencao)
{
    global $conexao;
    $dataExecucao = esc($manutencao->getDataExecucao());
    $custo = (float) $manutencao->getCusto();
    $observacoes = esc($manutencao->getObservacoes());

    if ($manutencao->getCusto() === "" || $manutencao->getCusto() === null) {
        echo "Indique o custo da manutencao";
        return;
    }

    $sql = "update manutencao set dataExecucao='{$dataExecucao}', custo={$custo}, observacoes='{$observacoes}', estado='Concluida' where idManutencao=" . (int) $manutencao->getIdManutencao() . " and estado='Agendada'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_affected_rows($conexao) > 0) {
        echo "Manutencao concluida";
        registarLog("Concluiu manutencao");
    } elseif ($result) {
        echo "Esta manutencao ja nao esta agendada";
    } else {
        echo "Ocorreu um erro ao concluir a manutencao: " . mysqli_error($conexao);
    }
}


// A manutencao nao e apagada, fica com o estado Cancelada
function cancelarManutencao($idManutencao)
{
    global $conexao;
    $sql = "update manutencao set estado='Cancelada' where idManutencao=" . (int) $idManutencao . " and estado='Agendada'";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Manutencao cancelada";
        registarLog("Cancelou manutencao");
    } else {
        echo "Ocorreu um erro ao cancelar a manutencao: " . mysqli_error($conexao);
    }
}


function encontraManutencao($id)
{
    global $conexao;
    $sql = "select mt.*, v.matricula
            from manutencao mt
            join veiculo v on v.idVeiculo = mt.idVeiculo
            where mt.idManutencao=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Manutencao($rs['idManutencao'], $rs['idVeiculo'], $rs['matricula'], $rs['tipo'], $rs['descricao'], $rs['dataPrevista'], $rs['dataExecucao'], $rs['custo'], $rs['observacoes'], $rs['estado']);
    }

    return null;
}


function pesquisarManutencao($pesquisa)
{
    global $conexao;
    $manutencoes = array();
    $pesquisa = esc($pesquisa);
    $sql = "select mt.*, v.matricula
            from manutencao mt
            join veiculo v on v.idVeiculo = mt.idVeiculo
            where v.matricula like '%{$pesquisa}%'
               or mt.tipo like '%{$pesquisa}%'
               or mt.descricao like '%{$pesquisa}%'
               or mt.dataPrevista like '%{$pesquisa}%'
               or mt.estado like '%{$pesquisa}%'
            order by mt.dataPrevista";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $manutencao = new Manutencao($rs['idManutencao'], $rs['idVeiculo'], $rs['matricula'], $rs['tipo'], $rs['descricao'], $rs['dataPrevista'], $rs['dataExecucao'], $rs['custo'], $rs['observacoes'], $rs['estado']);
            array_push($manutencoes, $manutencao);
        }
    }
    return $manutencoes;
}


// controller/controllerManutencoes.php
function contarManutencoes()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from manutencao");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}