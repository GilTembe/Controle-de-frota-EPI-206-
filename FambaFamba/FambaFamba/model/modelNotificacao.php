<?php

class Notificacao
{
    private $idNotificacao;
    private $idUtilizador;
    private $tipo;
    private $mensagem;
    private $ligacao;
    private $idReferencia;
    private $lida;
    private $dataCriacao;

    function __construct($idNotificacao, $idUtilizador, $tipo, $mensagem, $ligacao, $idReferencia, $lida, $dataCriacao)
    {
        $this->idNotificacao = $idNotificacao;
        $this->idUtilizador = $idUtilizador;
        $this->tipo = $tipo;
        $this->mensagem = $mensagem;
        $this->ligacao = $ligacao;
        $this->idReferencia = $idReferencia;
        $this->lida = $lida;
        $this->dataCriacao = $dataCriacao;
    }

    public function getIdNotificacao()
    {
        return $this->idNotificacao;
    }

    public function getIdUtilizador()
    {
        return $this->idUtilizador;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getMensagem()
    {
        return $this->mensagem;
    }

    public function getLigacao()
    {
        return $this->ligacao;
    }

    public function getIdReferencia()
    {
        return $this->idReferencia;
    }

    public function getLida()
    {
        return $this->lida;
    }

    public function getDataCriacao()
    {
        return $this->dataCriacao;
    }
}
