<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelMotorista.php");
include_once(__DIR__ . "/controllerLog.php");

function listarMotoristas()
{
    global $conexao;
    $motoristas = array();
    $sql = "select m.*, u.nome, v.matricula
            from motorista m
            join utilizador u on u.idUtilizador = m.idUtilizador
            left join veiculo v on v.idMotorista = m.idMotorista
            order by u.nome";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $motorista = new Motorista($rs['idMotorista'], $rs['idUtilizador'], $rs['nome'], $rs['numeroCarta'], $rs['categoria'], $rs['matricula']);
            array_push($motoristas, $motorista);
        }
    }
    return $motoristas;
}


function cadastrarMotorista($motorista)
{
    global $conexao;
    $idUtilizador = (int) $motorista->getIdUtilizador();
    $carta = esc($motorista->getNumeroCarta());
    $categoria = esc($motorista->getCategoria());

    $sql = "select * from motorista where idUtilizador={$idUtilizador}";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Este utilizador ja esta registado como motorista";
    } else {
        $sql = "insert into motorista (idUtilizador, numeroCarta, categoria) values ({$idUtilizador}, '{$carta}', '{$categoria}')";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            echo "Motorista inserido";
            registarLog("Registou motorista");
        } else {
            echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
        }
    }
}


function removerMotorista($idMotorista)
{
    global $conexao;
    $sql = "delete from motorista where idMotorista=" . (int) $idMotorista;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Motorista removido";
        registarLog("Removeu motorista");
    } else {
        echo "Nao e possivel remover: o motorista ja tem viagens ou abastecimentos";
    }
}


function editarMotorista($motorista)
{
    global $conexao;
    $carta = esc($motorista->getNumeroCarta());
    $categoria = esc($motorista->getCategoria());
    $sql = "update motorista set numeroCarta='{$carta}', categoria='{$categoria}' where idMotorista=" . (int) $motorista->getIdMotorista();
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Motorista actualizado";
        registarLog("Editou motorista");
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}


function encontraMotorista($id)
{
    global $conexao;
    $sql = "select m.*, u.nome, v.matricula
            from motorista m
            join utilizador u on u.idUtilizador = m.idUtilizador
            left join veiculo v on v.idMotorista = m.idMotorista
            where m.idMotorista=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Motorista($rs['idMotorista'], $rs['idUtilizador'], $rs['nome'], $rs['numeroCarta'], $rs['categoria'], $rs['matricula']);
    }

    return null;
}


// Motorista que corresponde ao utilizador com sessao iniciada
function encontraMotoristaPorUtilizador($idUtilizador)
{
    global $conexao;
    $sql = "select m.*, u.nome, v.matricula
            from motorista m
            join utilizador u on u.idUtilizador = m.idUtilizador
            left join veiculo v on v.idMotorista = m.idMotorista
            where m.idUtilizador=" . (int) $idUtilizador;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Motorista($rs['idMotorista'], $rs['idUtilizador'], $rs['nome'], $rs['numeroCarta'], $rs['categoria'], $rs['matricula']);
    }

    return null;
}


function pesquisarMotorista($pesquisa)
{
    global $conexao;
    $motoristas = array();
    $pesquisa = esc($pesquisa);
    $sql = "select m.*, u.nome, v.matricula
            from motorista m
            join utilizador u on u.idUtilizador = m.idUtilizador
            left join veiculo v on v.idMotorista = m.idMotorista
            where u.nome like '%{$pesquisa}%'
               or m.numeroCarta like '%{$pesquisa}%'
               or m.categoria like '%{$pesquisa}%'
               or v.matricula like '%{$pesquisa}%'
            order by u.nome";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $motorista = new Motorista($rs['idMotorista'], $rs['idUtilizador'], $rs['nome'], $rs['numeroCarta'], $rs['categoria'], $rs['matricula']);
            array_push($motoristas, $motorista);
        }
    }
    return $motoristas;
}


function contarMotoristas()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from motorista");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}
