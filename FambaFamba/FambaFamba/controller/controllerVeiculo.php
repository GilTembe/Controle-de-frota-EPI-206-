<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../model/modelVeiculo.php");
include_once(__DIR__ . "/controllerLog.php");

function listarVeiculos()
{
    global $conexao;
    $veiculos = array();
    $sql = "select v.*, u.nome as nomeMotorista
            from veiculo v
            left join motorista m on m.idMotorista = v.idMotorista
            left join utilizador u on u.idUtilizador = m.idUtilizador
            order by v.matricula";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $veiculo = new Veiculo($rs['idVeiculo'], $rs['matricula'], $rs['marca'], $rs['modelo'], $rs['combustivel'], $rs['quilometragem'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['validadeSeguro'], $rs['validadeInspeccao'], $rs['activo']);
            array_push($veiculos, $veiculo);
        }
    }
    return $veiculos;
}


function cadastrarVeiculo($veiculo)
{
    global $conexao;
    $matricula = esc($veiculo->getMatricula());
    $marca = esc($veiculo->getMarca());
    $modelo = esc($veiculo->getModelo());
    $combustivel = esc($veiculo->getCombustivel());
    $idMotorista = $veiculo->getIdMotorista() ? (int) $veiculo->getIdMotorista() : "null";
    $seguro = $veiculo->getValidadeSeguro() ? "'" . esc($veiculo->getValidadeSeguro()) . "'" : "null";
    $inspeccao = $veiculo->getValidadeInspeccao() ? "'" . esc($veiculo->getValidadeInspeccao()) . "'" : "null";

    $sql = "select * from veiculo where matricula='{$matricula}'";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Ja existe um veiculo com essa matricula";
        return;
    }

    if ($idMotorista != "null") {
        $sql = "select * from veiculo where idMotorista={$idMotorista}";
        $result = mysqli_query($conexao, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            echo "Esse motorista ja esta atribuido a outro veiculo";
            return;
        }
    }

    $sql = "insert into veiculo (matricula, marca, modelo, combustivel, idMotorista, validadeSeguro, validadeInspeccao) values ('{$matricula}', '{$marca}', '{$modelo}', '{$combustivel}', {$idMotorista}, {$seguro}, {$inspeccao})";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Veiculo inserido";
        registarLog("Registou veiculo " . $veiculo->getMatricula());
    } else {
        echo "Ocorreu um erro ao gravar os dados: " . mysqli_error($conexao);
    }
}


function editarVeiculo($veiculo)
{
    global $conexao;
    $id = (int) $veiculo->getIdVeiculo();
    $matricula = esc($veiculo->getMatricula());
    $marca = esc($veiculo->getMarca());
    $modelo = esc($veiculo->getModelo());
    $combustivel = esc($veiculo->getCombustivel());
    $idMotorista = $veiculo->getIdMotorista() ? (int) $veiculo->getIdMotorista() : "null";
    $seguro = $veiculo->getValidadeSeguro() ? "'" . esc($veiculo->getValidadeSeguro()) . "'" : "null";
    $inspeccao = $veiculo->getValidadeInspeccao() ? "'" . esc($veiculo->getValidadeInspeccao()) . "'" : "null";

    $sql = "select * from veiculo where matricula='{$matricula}' and idVeiculo<>{$id}";
    $result = mysqli_query($conexao, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Ja existe um veiculo com essa matricula";
        return;
    }

    if ($idMotorista != "null") {
        $sql = "select * from veiculo where idMotorista={$idMotorista} and idVeiculo<>{$id}";
        $result = mysqli_query($conexao, $sql);
        if ($result && mysqli_num_rows($result) > 0) {
            echo "Esse motorista ja esta atribuido a outro veiculo";
            return;
        }
    }

    $sql = "update veiculo set matricula='{$matricula}', marca='{$marca}', modelo='{$modelo}', combustivel='{$combustivel}', idMotorista={$idMotorista}, validadeSeguro={$seguro}, validadeInspeccao={$inspeccao} where idVeiculo={$id}";
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Veiculo actualizado";
        registarLog("Editou veiculo " . $veiculo->getMatricula());
    } else {
        echo "Ocorreu um erro ao atualizar os dados: " . mysqli_error($conexao);
    }
}


// Activa ou desactiva o veiculo (o veiculo nao e apagado)
function alternarVeiculo($idVeiculo)
{
    global $conexao;
    $sql = "update veiculo set activo = 1 - activo where idVeiculo=" . (int) $idVeiculo;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        echo "Estado do veiculo alterado";
        registarLog("Alterou o estado de um veiculo");
    } else {
        echo "Ocorreu um erro ao alterar o estado: " . mysqli_error($conexao);
    }
}


function encontraVeiculo($id)
{
    global $conexao;
    $sql = "select v.*, u.nome as nomeMotorista
            from veiculo v
            left join motorista m on m.idMotorista = v.idMotorista
            left join utilizador u on u.idUtilizador = m.idUtilizador
            where v.idVeiculo=" . (int) $id;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Veiculo($rs['idVeiculo'], $rs['matricula'], $rs['marca'], $rs['modelo'], $rs['combustivel'], $rs['quilometragem'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['validadeSeguro'], $rs['validadeInspeccao'], $rs['activo']);
    }

    return null;
}


// Veiculo atribuido a um motorista (usado na area do motorista)
function encontraVeiculoDoMotorista($idMotorista)
{
    global $conexao;
    $sql = "select v.*, u.nome as nomeMotorista
            from veiculo v
            left join motorista m on m.idMotorista = v.idMotorista
            left join utilizador u on u.idUtilizador = m.idUtilizador
            where v.idMotorista=" . (int) $idMotorista;
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rs = mysqli_fetch_assoc($result);
        return new Veiculo($rs['idVeiculo'], $rs['matricula'], $rs['marca'], $rs['modelo'], $rs['combustivel'], $rs['quilometragem'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['validadeSeguro'], $rs['validadeInspeccao'], $rs['activo']);
    }

    return null;
}


function pesquisarVeiculo($pesquisa)
{
    global $conexao;
    $veiculos = array();
    $pesquisa = esc($pesquisa);
    $sql = "select v.*, u.nome as nomeMotorista
            from veiculo v
            left join motorista m on m.idMotorista = v.idMotorista
            left join utilizador u on u.idUtilizador = m.idUtilizador
            where v.matricula like '%{$pesquisa}%'
               or v.marca like '%{$pesquisa}%'
               or v.modelo like '%{$pesquisa}%'
               or v.combustivel like '%{$pesquisa}%'
               or u.nome like '%{$pesquisa}%'
            order by v.matricula";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        while ($rs = mysqli_fetch_assoc($result)) {
            $veiculo = new Veiculo($rs['idVeiculo'], $rs['matricula'], $rs['marca'], $rs['modelo'], $rs['combustivel'], $rs['quilometragem'], $rs['idMotorista'], $rs['nomeMotorista'], $rs['validadeSeguro'], $rs['validadeInspeccao'], $rs['activo']);
            array_push($veiculos, $veiculo);
        }
    }
    return $veiculos;
}


function contarVeiculosActivos()
{
    global $conexao;
    $result = mysqli_query($conexao, "select count(*) as total from veiculo where activo=1");
    $rs = $result ? mysqli_fetch_assoc($result) : null;
    return $rs ? (int) $rs['total'] : 0;
}
