<?php
class Utilizador
{
    private $idUtilizador;
    private $nome;
    private $bi;
    private $dataNascimento;
    private $endereco;
    private $email;
    private $username;
    private $idPerfil;
    private $nomePerfil;

    public function __construct($idUtilizador, $nome, $bi, $dataNascimento, $endereco, $email, $username, $idPerfil, $nomePerfil)
    {
        $this->idUtilizador = $idUtilizador;
        $this->nome = $nome;
        $this->bi = $bi;
        $this->dataNascimento = $dataNascimento;
        $this->endereco = $endereco;
        $this->email = $email;
        $this->username = $username;
        $this->idPerfil = $idPerfil;
        $this->nomePerfil = $nomePerfil;
    }

    public function getIdUtilizador() { return $this->idUtilizador; }
    public function setIdUtilizador($idUtilizador) { $this->idUtilizador = $idUtilizador; }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getBi() { return $this->bi; }
    public function setBi($bi) { $this->bi = $bi; }

    public function getDataNascimento() { return $this->dataNascimento; }
    public function setDataNascimento($dataNascimento) { $this->dataNascimento = $dataNascimento; }

    public function getEndereco() { return $this->endereco; }
    public function setEndereco($endereco) { $this->endereco = $endereco; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getUsername() { return $this->username; }
    public function setUsername($username) { $this->username = $username; }

    public function getIdPerfil() { return $this->idPerfil; }
    public function setIdPerfil($idPerfil) { $this->idPerfil = $idPerfil; }

    public function getNomePerfil() { return $this->nomePerfil; }
    public function setNomePerfil($nomePerfil) { $this->nomePerfil = $nomePerfil; }
}
