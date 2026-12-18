<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelNotificacao.php");

function sincronizarNotificacoes($idUtilizador)
{
    global $conexao;
    $idUtilizador = (int) $idUtilizador;
    $hoje = date("Y-m-d");
    $limite = date("Y-m-d", strtotime("+7 days"));

    $sql = "insert into notificacao (idUtilizador, tipo, mensagem, ligacao, idReferencia)
            select m.idUtilizador, 'viagem',concat(case when t.dataInicio = '{$hoje}' then 'Viagem hoje: '
            when t.dataInicio = date_add('{$hoje}', interval 1 day) then 'Viagem amanha: '
            else 'Viagem agendada: ' end,
            t.origem, ' - ', t.destino, ' (', date_format(t.dataInicio, '%d/%m/%Y'), ') com ', v.matricula),
            'motorista/minhas-viagens.php', t.idViagem
            from viagem t
            join motorista m on m.idMotorista = t.idMotorista
            join veiculo v on v.idVeiculo = t.idVeiculo
            where m.idUtilizador = {$idUtilizador} and t.kmFinal is null and t.dataInicio >= '{$hoje}'
            on duplicate key update lida = if(mensagem <> values(mensagem), 0, lida), mensagem = values(mensagem)";
    mysqli_query($conexao, $sql);

    $sql = "delete from notificacao where idUtilizador = {$idUtilizador} and tipo = 'viagem' and idReferencia not in (
                select t.idViagem from viagem t
                join motorista m on m.idMotorista = t.idMotorista
                where m.idUtilizador = {$idUtilizador} and t.kmFinal is null and t.dataInicio >= '{$hoje}')";
    mysqli_query($conexao, $sql);

    if (function_exists("temPermissao") && temPermissao("manutencoes", "ver")) {
        $sql = "insert into notificacao (idUtilizador, tipo, mensagem, ligacao, idReferencia)
                select {$idUtilizador}, 'manutencao',
                concat(case when mt.dataPrevista < '{$hoje}' then 'Manutencao atrasada: 'when mt.dataPrevista = '{$hoje}' then 'Manutencao hoje: '
                else 'Manutencao proxima: ' end,
                              v.matricula, ' - ', mt.tipo, ' (', date_format(mt.dataPrevista, '%d/%m/%Y'), ')',
                              ifnull(concat(' - ', left(mt.descricao, 60)), '')),
                       'manutencoes.php', mt.idManutencao
                from manutencao mt
                join veiculo v on v.idVeiculo = mt.idVeiculo
                where mt.estado = 'Agendada' and mt.dataPrevista <= '{$limite}'
                on duplicate key update lida = if(mensagem <> values(mensagem), 0, lida), mensagem = values(mensagem)";
        mysqli_query($conexao, $sql);

        $sql = "delete from notificacao where idUtilizador = {$idUtilizador} and tipo = 'manutencao' and idReferencia not in (
                    select idManutencao from manutencao where estado = 'Agendada' and dataPrevista <= '{$limite}')";
        mysqli_query($conexao, $sql);
    } else {
        mysqli_query($conexao, "delete from notificacao where idUtilizador = {$idUtilizador} and tipo = 'manutencao'");
    }
}


function listarNotificacoes($idUtilizador)
{
    global $conexao;
    $notificacoes = array();
    $sql = "select * from notificacao where idUtilizador=" . (int) $idUtilizador . " order by lida asc, dataCriacao desc, idNotificacao desc";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $notificacao = new Notificacao($rs['idNotificacao'], $rs['idUtilizador'], $rs['tipo'], $rs['mensagem'], $rs['ligacao'], $rs['idReferencia'], $rs['lida'], $rs['dataCriacao']);
            array_push($notificacoes, $notificacao);
        }
    }
    return $notificacoes;
}

function contarNotificacoesNaoLidas($idUtilizador)
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from notificacao where lida=0 and idUtilizador=" . (int) $idUtilizador);
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}

function encontraNotificacao($id, $idUtilizador)
{
    global $conexao;
    $sql = "select * from notificacao where idNotificacao=" . (int) $id . " and idUtilizador=" . (int) $idUtilizador;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Notificacao($rs['idNotificacao'], $rs['idUtilizador'], $rs['tipo'], $rs['mensagem'], $rs['ligacao'], $rs['idReferencia'], $rs['lida'], $rs['dataCriacao']);
    }

    return null;
}

function marcarNotificacaoLida($idNotificacao, $idUtilizador)
{
    global $conexao;
    $sql = "update notificacao set lida=1 where idNotificacao=" . (int) $idNotificacao . " and idUtilizador=" . (int) $idUtilizador;
    mysqli_query($conexao, $sql);
}

function marcarTodasLidas($idUtilizador)
{
    global $conexao;
    $sql = "update notificacao set lida=1 where idUtilizador=" . (int) $idUtilizador;
    mysqli_query($conexao, $sql);
}
