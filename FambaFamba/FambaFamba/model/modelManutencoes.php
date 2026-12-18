<?php

class Manutencao
{
    private $idManutencao;
    private $idVeiculo;
    private $matricula;
    private $tipo;
    private $descricao;
    private $dataPrevista;
    private $dataExecucao;
    private $custo;
    private $observacoes;
    private $estado;

    function __construct($idManutencao, $idVeiculo, $matricula, $tipo, $descricao, $dataPrevista, $dataExecucao, $custo, $observacoes, $estado)
    {
        $this->idManutencao = $idManutencao;
        $this->idVeiculo = $idVeiculo;
        $this->matricula = $matricula;
        $this->tipo = $tipo;
        $this->descricao = $descricao;
        $this->dataPrevista = $dataPrevista;
        $this->dataExecucao = $dataExecucao;
        $this->custo = $custo;
        $this->observacoes = $observacoes;
        $this->estado = $estado;
    }

    public function getIdManutencao()
    {
        return $this->idManutencao;
    }

    public function setIdManutencao($idManutencao)
    {
        $this->idManutencao = $idManutencao;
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

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function getDataPrevista()
    {
        return $this->dataPrevista;
    }

    public function setDataPrevista($dataPrevista)
    {
        $this->dataPrevista = $dataPrevista;
    }

    public function getDataExecucao()
    {
        return $this->dataExecucao;
    }

    public function setDataExecucao($dataExecucao)
    {
        $this->dataExecucao = $dataExecucao;
    }

    public function getCusto()
    {
        return $this->custo;
    }

    public function setCusto($custo)
    {
        $this->custo = $custo;
    }

    public function getObservacoes()
    {
        return $this->observacoes;
    }

    public function setObservacoes($observacoes)
    {
        $this->observacoes = $observacoes;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }
}