<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelLog.php");

function registarLog($accao)
{
    global $conexao;
    $id = $_SESSION['idUtilizador'] ?? null;

    $stmt = mysqli_prepare($conexao, 'INSERT INTO log (idUtilizador, accao, dataAccao) VALUES (?, ?, NOW())');
    mysqli_stmt_bind_param($stmt, 'is', $id, $accao);
    mysqli_stmt_execute($stmt);
}


function listarLogs()
{
    global $conexao;
    $logs = array();
    $sql = "select l.*, u.nome as nomeUtilizador, p.nomePerfil
            from log l
            left join utilizador u on u.idUtilizador = l.idUtilizador
            left join perfil p on p.idPerfil = u.idPerfil
            order by l.dataAccao desc, l.idLog desc
            limit 500";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $log = new Log($rs['idLog'], $rs['dataAccao'], $rs['nomeUtilizador'], $rs['nomePerfil'], $rs['accao']);
            array_push($logs, $log);
        }
    }
    return $logs;
}


function pesquisarLog($pesquisa)
{
    global $conexao;
    $logs = array();
    $pesquisa = esc($pesquisa);
    $sql = "select l.*, u.nome as nomeUtilizador, p.nomePerfil
            from log l
            left join utilizador u on u.idUtilizador = l.idUtilizador
            left join perfil p on p.idPerfil = u.idPerfil
            where u.nome like '%{$pesquisa}%'
               or p.nomePerfil like '%{$pesquisa}%'
               or l.accao like '%{$pesquisa}%'
               or l.dataAccao like '%{$pesquisa}%'
            order by l.dataAccao desc, l.idLog desc
            limit 500";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $log = new Log($rs['idLog'], $rs['dataAccao'], $rs['nomeUtilizador'], $rs['nomePerfil'], $rs['accao']);
            array_push($logs, $log);
        }
    }
    return $logs;
}
