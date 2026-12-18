<?php
class Motorista
{
    private $idMotorista;
    private $idUtilizador;
    private $nome;
    private $numeroCarta;
    private $categoria;
    private $matricula;

    public function __construct($idMotorista, $idUtilizador, $nome, $numeroCarta, $categoria, $matricula)
    {
        $this->idMotorista = $idMotorista;
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->numeroCarta = $numeroCarta;
        $this->categoria = $categoria;
        $this->matricula = $matricula;
    }

    public function getIdMotorista() { return $this->idMotorista; }
    public function setIdMotorista($idMotorista) { $this->idMotorista = $idMotorista; }

    public function getIdUtilizador() { return $this->idUtilizador; }
    public function setIdUtilizador($idUtilizador) { $this->idUtilizador = $idUtilizador; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getNumeroCarta() { return $this->numeroCarta; }
    public function setNumeroCarta($numeroCarta) { $this->numeroCarta = $numeroCarta; }

    public function getCategoria() { return $this->categoria; }
    public function setCategoria($categoria) { $this->categoria = $categoria; }

    // Matrícula do veículo atribuído (vazio se não tiver)
    public function getMatricula() { return $this->matricula; }
    public function setMatricula($matricula) { $this->matricula = $matricula; }
}
