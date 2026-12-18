<?php

class Viagem
{
    private $idViagem;
    private $origem;
    private $destino;
    private $idVeiculo;
    private $matricula;
    private $idMotorista;
    private $nomeMotorista;
    private $dataInicio;
    private $kmInicial;
    private $kmFinal;

    function __construct($idViagem, $origem, $destino, $idVeiculo, $matricula, $idMotorista, $nomeMotorista, $dataInicio, $kmInicial, $kmFinal)
    {
        $this->idViagem = $idViagem;
        $this->origem = $origem;
        $this->destino = $destino;
        $this->idVeiculo = $idVeiculo;
        $this->matricula = $matricula;
        $this->idMotorista = $idMotorista;
        $this->nomeMotorista = $nomeMotorista;
        $this->dataInicio = $dataInicio;
        $this->kmInicial = $kmInicial;
        $this->kmFinal = $kmFinal;
    }

    public function getIdViagem()
    {
        return $this->idViagem;
    }

    public function setIdViagem($idViagem)
    {
        $this->idViagem = $idViagem;
    }

    public function getOrigem()
    {
        return $this->origem;
    }

    public function setOrigem($origem)
    {
        $this->origem = $origem;
    }

    public function getDestino()
    {
        return $this->destino;
    }

    public function setDestino($destino)
    {
        $this->destino = $destino;
    }

    public function getIdVeiculo()
    {
        return $this->idVeiculo;
    }

    public function setIdVeiculo($idVeiculo)
    {
        $this->idVeiculo = $idVeiculo;
    }

    public function getMatricula()
    {
        return $this->matricula;
    }

    public function setMatricula($matricula)
    {
        $this->matricula = $matricula;
    }

    public function getIdMotorista()
    {
        return $this->idMotorista;
    }

    public function setIdMotorista($idMotorista)
    {
        $this->idMotorista = $idMotorista;
    }

    public function getNomeMotorista()
    {
        return $this->nomeMotorista;
    }

    public function setNomeMotorista($nomeMotorista)
    {
        $this->nomeMotorista = $nomeMotorista;
    }

    public function getDataInicio()
    {
        return $this->dataInicio;
    }

    public function setDataInicio($dataInicio)
    {
        $this->dataInicio = $dataInicio;
    }

    public function getKmInicial()
    {
        return $this->kmInicial;
    }

    public function setKmInicial($kmInicial)
    {
        $this->kmInicial = $kmInicial;
    }

    public function getKmFinal()
    {
        return $this->kmFinal;
    }

    public function setKmFinal($kmFinal)
    {
        $this->kmFinal = $kmFinal;
    }

    // Concluida (tem km final), Em curso (tem km inicial) ou A realizar
    public function getEstado()
    {
        if ($this->kmFinal !== null && $this->kmFinal !== "") {
            return "Concluida";
        }
        if ($this->kmInicial !== null && $this->kmInicial !== "") {
            return "Em curso";
        }
        return "A realizar";
    }
}
