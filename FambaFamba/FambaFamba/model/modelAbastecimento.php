<?php

class Abastecimento
{
    private $idAbastecimento;
    private $idVeiculo;
    private $matricula;
    private $idMotorista;
    private $nomeMotorista;
    private $dataAbastecimento;
    private $litros;
    private $custo;
    private $posto;

    function __construct($idAbastecimento, $idVeiculo, $matricula, $idMotorista, $nomeMotorista, $dataAbastecimento, $litros, $custo, $posto)
    {
        $this->idAbastecimento = $idAbastecimento;
        $this->idVeiculo = $idVeiculo;
        $this->matricula = $matricula;
        $this->idMotorista = $idMotorista;
        $this->nomeMotorista = $nomeMotorista;
        $this->dataAbastecimento = $dataAbastecimento;
        $this->litros = $litros;
        $this->custo = $custo;
        $this->posto = $posto;
    }

    public function getIdAbastecimento()
    {
        return $this->idAbastecimento;
    }

    public function setIdAbastecimento($idAbastecimento)
    {
        $this->idAbastecimento = $idAbastecimento;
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

    public function getDataAbastecimento()
    {
        return $this->dataAbastecimento;
    }

    public function setDataAbastecimento($dataAbastecimento)
    {
        $this->dataAbastecimento = $dataAbastecimento;
    }

    public function getLitros()
    {
        return $this->litros;
    }

    public function setLitros($litros)
    {
        $this->litros = $litros;
    }

    public function getCusto()
    {
        return $this->custo;
    }

    public function setCusto($custo)
    {
        $this->custo = $custo;
    }

    public function getPosto()
    {
        return $this->posto;
    }

    public function setPosto($posto)
    {
        $this->posto = $posto;
    }
}