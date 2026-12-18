<?php
class Veiculo
{
    private $idVeiculo;
    private $matricula;
    private $marca;
    private $modelo;
    private $combustivel;
    private $quilometragem;
    private $idMotorista;
    private $nomeMotorista;
    private $validadeSeguro;
    private $validadeInspeccao;
    private $activo;

    public function __construct($idVeiculo, $matricula, $marca, $modelo, $combustivel, $quilometragem, $idMotorista, $nomeMotorista, $validadeSeguro, $validadeInspeccao, $activo)
    {
        $this->idVeiculo = $idVeiculo;
        $this->matricula = $matricula;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->quilometragem = $quilometragem;
        $this->idMotorista = $idMotorista;
        $this->nomeMotorista = $nomeMotorista;
        $this->validadeSeguro = $validadeSeguro;
        $this->validadeInspeccao = $validadeInspeccao;
        $this->activo = $activo;
    }

    public function getIdVeiculo() { return $this->idVeiculo; }
    public function setIdVeiculo($idVeiculo) { $this->idVeiculo = $idVeiculo; }

    public function getMatricula() { return $this->matricula; }
    public function setMatricula($matricula) { $this->matricula = $matricula; }

    public function getMarca() { return $this->marca; }
    public function setMarca($marca) { $this->marca = $marca; }

    public function getModelo() { return $this->modelo; }
    public function setModelo($modelo) { $this->modelo = $modelo; }

    public function getCombustivel() { return $this->combustivel; }
    public function setCombustivel($combustivel) { $this->combustivel = $combustivel; }

    public function getQuilometragem() { return $this->quilometragem; }
    public function setQuilometragem($quilometragem) { $this->quilometragem = $quilometragem; }

    public function getIdMotorista() { return $this->idMotorista; }
    public function setIdMotorista($idMotorista) { $this->idMotorista = $idMotorista; }

    public function getNomeMotorista() { return $this->nomeMotorista; }
    public function setNomeMotorista($nomeMotorista) { $this->nomeMotorista = $nomeMotorista; }

    public function getValidadeSeguro() { return $this->validadeSeguro; }
    public function setValidadeSeguro($validadeSeguro) { $this->validadeSeguro = $validadeSeguro; }

    public function getValidadeInspeccao() { return $this->validadeInspeccao; }
    public function setValidadeInspeccao($validadeInspeccao) { $this->validadeInspeccao = $validadeInspeccao; }

    public function getActivo() { return $this->activo; }
    public function setActivo($activo) { $this->activo = $activo; }
}
