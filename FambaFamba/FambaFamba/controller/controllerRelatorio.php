<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelRelatorio.php");
include_once(__DIR__ . "/../model/modelViagens.php");
include_once(__DIR__ . "/../model/modelAbastecimento.php");
include_once(__DIR__ . "/../model/modelManutencoes.php");
include_once(__DIR__ . "/controllerVeiculo.php");
include_once(__DIR__ . "/controllerLog.php");

// Viagens do veiculo que comecaram dentro do periodo
function viagensDoVeiculo($idVeiculo, $inicio, $fim)
{
    global $conexao;
    $viagens = array();
    $sql = "select t.*, v.matricula, u.nome as nomeMotorista
            from viagem t
            join veiculo v on v.idVeiculo = t.idVeiculo
            join motorista m on m.idMotorista = t.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where t.idVeiculo={$idVeiculo}
              and t.dataInicio between '{$inicio}' and '{$fim}'
            order by t.dataInicio";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $viagem = new Viagem($rs['idViagem'], $rs['origem'], $rs['destino'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataInicio'], $rs['kmInicial'], $rs['kmFinal']);
            array_push($viagens, $viagem);
        }
    }
    return $viagens;
}


// Abastecimentos do veiculo feitos dentro do periodo
function abastecimentosDoVeiculo($idVeiculo, $inicio, $fim)
{
    global $conexao;
    $abastecimentos = array();
    $sql = "select a.*, v.matricula, u.nome as nomeMotorista
            from abastecimento a
            join veiculo v on v.idVeiculo = a.idVeiculo
            join motorista m on m.idMotorista = a.idMotorista
            join utilizador u on u.idUtilizador = m.idUtilizador
            where a.idVeiculo={$idVeiculo}
              and a.dataAbastecimento between '{$inicio}' and '{$fim}'
            order by a.dataAbastecimento";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $abastecimento = new Abastecimento($rs['idAbastecimento'], $rs['idVeiculo'], $rs['matricula'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['dataAbastecimento'], $rs['litros'], $rs['custo'], $rs['posto']);
            array_push($abastecimentos, $abastecimento);
        }
    }
    return $abastecimentos;
}


// Manutencoes do veiculo no periodo (data de execucao, ou data prevista se ainda nao foi feita).
// As canceladas ficam de fora.
function manutencoesDoVeiculo($idVeiculo, $inicio, $fim)
{
    global $conexao;
    $manutencoes = array();
    $sql = "select mt.*, v.matricula
            from manutencao mt
            join veiculo v on v.idVeiculo = mt.idVeiculo
            where mt.idVeiculo={$idVeiculo}
              and mt.estado<>'Cancelada'
              and coalesce(mt.dataExecucao, mt.dataPrevista) between '{$inicio}' and '{$fim}'
            order by coalesce(mt.dataExecucao, mt.dataPrevista)";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $manutencao = new Manutencao($rs['idManutencao'], $rs['idVeiculo'], $rs['matricula'], $rs['tipo'], $rs['descricao'], $rs['dataPrevista'], $rs['dataExecucao'], $rs['custo'], $rs['observacoes'], $rs['estado']);
            array_push($manutencoes, $manutencao);
        }
    }
    return $manutencoes;
}


// Relatorio mensal de um veiculo. Devolve null se o veiculo nao existe.
function gerarRelatorioVeiculo($idVeiculo, $mes, $ano)
{
    $idVeiculo = (int) $idVeiculo;
    $mes = (int) $mes;
    $ano = (int) $ano;

    if ($mes < 1 || $mes > 12 || $ano < 2000) {
        echo "Mes ou ano invalido";
        return null;
    }

    $veiculo = encontraVeiculo($idVeiculo);
    if ($veiculo == null) {
        echo "Veiculo nao encontrado";
        return null;
    }

    $inicio = sprintf("%04d-%02d-01", $ano, $mes);
    $fim = date("Y-m-t", strtotime($inicio));

    $viagens = viagensDoVeiculo($idVeiculo, $inicio, $fim);
    $abastecimentos = abastecimentosDoVeiculo($idVeiculo, $inicio, $fim);
    $manutencoes = manutencoesDoVeiculo($idVeiculo, $inicio, $fim);

    registarLog("Consultou relatorio do veiculo " . $veiculo->getMatricula() . " (" . $mes . "/" . $ano . ")");
    return new RelatorioVeiculo($veiculo, $mes, $ano, $viagens, $abastecimentos, $manutencoes);
}
