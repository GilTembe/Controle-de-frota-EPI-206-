<?php

class Log
{
    private $idLog;
    private $dataAccao;
    private $nomeUtilizador;
    private $nomePerfil;
    private $accao;

    function __construct($idLog, $dataAccao, $nomeUtilizador, $nomePerfil, $accao)
    {
        $this->idLog = $idLog;
        $this->dataAccao = $dataAccao;
        $this->nomeUtilizador = $nomeUtilizador;
        $this->nomePerfil = $nomePerfil;
        $this->accao = $accao;
    }

    public function getIdLog()
    {
        return $this->idLog;
    }

    public function getDataAccao()
    {
        return $this->dataAccao;
    }

    public function getNomeUtilizador()
    {
        return $this->nomeUtilizador;
    }

    public function getNomePerfil()
    {
        return $this->nomePerfil;
    }

    public function getAccao()
    {
        return $this->accao;
    }
}
