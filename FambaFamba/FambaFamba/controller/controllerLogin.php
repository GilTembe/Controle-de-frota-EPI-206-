<?php

include_once(__DIR__ . "/../config/conexao.php");
include_once(__DIR__ . "/../config/ajuda.php");
include_once(__DIR__ . "/controllerLog.php");

class Sessao
{
    private $logado = false;
    public $idUtilizador;
    public $email;

    function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            // O cookie da sessao morre quando o browser fecha
            session_set_cookie_params(array('lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'));
            session_start();
        }
        $this->verificar_login();
    }

    private function verificar_login()
    {
        if (
            isset($_SESSION['idUtilizador']) &&
            isset($_SESSION['email'])
        ) {

            $this->idUtilizador = $_SESSION['idUtilizador'];
            $this->email = $_SESSION['email'];
            $this->logado = true;
        } else {

            unset($this->idUtilizador);
            unset($this->email);

            $this->logado = false;
        }
    }

    public function esta_logado()
    {
        return $this->logado;
    }

    public function login($utilizador)
    {
        if ($utilizador) {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            // Novo identificador de sessao a cada login
            session_regenerate_id(true);

            $_SESSION['idUtilizador'] = $utilizador['idUtilizador'];
            $this->idUtilizador = $_SESSION['idUtilizador'];
            $_SESSION['email'] = $utilizador['email'];
            $this->email = $_SESSION['email'];
            $_SESSION['nome'] = $utilizador['nome'];
            $_SESSION['username'] = $utilizador['username'];
            $_SESSION['idPerfil'] = $utilizador['idPerfil'];
            $_SESSION['perfil'] = $utilizador['nomePerfil'];
            $_SESSION['mudarSenha'] = $utilizador['mudarSenha'];

            $this->logado = true;
        }
    }

    public function logout()
    {
        unset($_SESSION['idUtilizador']);
        unset($this->idUtilizador);
        unset($_SESSION['email']);
        unset($this->email);
        unset($_SESSION['nome']);
        unset($_SESSION['username']);
        unset($_SESSION['idPerfil']);
        unset($_SESSION['perfil']);
        unset($_SESSION['mudarSenha']);

        $this->logado = false;

        // Destroi a sessao e apaga o cookie
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = array();
            if (ini_get("session.use_cookies")) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            }
            session_destroy();
        }
    }
}
$sessao = new Sessao();


// Procura o utilizador pelo e-mail ou pelo nome de utilizador
function buscarUtilizador($identificador)
{
    global $conexao;
    $identificador = esc($identificador);
    $sql = "select u.*, p.nomePerfil
            from utilizador u
            join perfil p on p.idPerfil = u.idPerfil
            where u.email='{$identificador}' or u.username='{$identificador}'";
    $result = mysqli_query($conexao, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }

    return null;
}


function login($identificador, $senha)
{
    global $sessao;

    $utilizador = buscarUtilizador($identificador);
    if ($utilizador) {
        if (password_verify($senha, $utilizador['senha'])) {
            $sessao->login($utilizador);
            registarLog("Entrou no sistema");
            if ($utilizador['mudarSenha'] == 1) {
                header("location:primeiro-acesso.php");
            } else {
                header("location:" . paginaInicial());
            }
            exit();
        } else {
            echo "Senha incorrecta";
        }
    } else {
        echo "Utilizador nao encontrado";
    }
}


// Chamada em login.php: quem chega ao ecra de entrada fica sempre sem sessao
function terminarSessao()
{
    global $sessao;
    if ($sessao->esta_logado()) {
        registarLog("Saiu do sistema");
    }
    $sessao->logout();
}


function logout()
{
    terminarSessao();
    header("location:login.php");
    exit();
}


// Repoe a palavra-passe para 12345678 e obriga a mudar no proximo login
function recuperarSenha($identificador)
{
    global $conexao;

    $utilizador = buscarUtilizador($identificador);
    if ($utilizador) {
        $senhaPadrao = password_hash("12345678", PASSWORD_DEFAULT);
        $sql = "update utilizador set senha='{$senhaPadrao}', mudarSenha=1 where idUtilizador={$utilizador['idUtilizador']}";
        $result = mysqli_query($conexao, $sql);
        if ($result) {
            echo "A palavra-passe foi reposta para 12345678. Entre e escolha uma nova.";
        } else {
            echo "Ocorreu um erro ao recuperar a senha: " . mysqli_error($conexao);
        }
    } else {
        echo "Utilizador nao encontrado";
    }
}


// Usada no primeiro acesso e em Alterar palavra-passe. Devolve true se a senha foi alterada
function alterarSenha($idUtilizador, $actual, $nova, $confirmar)
{
    global $conexao;
    $idUtilizador = (int) $idUtilizador;

    if (strlen($nova) < 8) {
        echo "A nova palavra-passe deve ter pelo menos 8 caracteres";
        return false;
    }
    if ($nova == "12345678") {
        echo "Escolha uma palavra-passe diferente da palavra-passe padrao";
        return false;
    }
    if ($nova !== $confirmar) {
        echo "A confirmacao nao coincide";
        return false;
    }

    $sql = "select senha from utilizador where idUtilizador=" . $idUtilizador;
    $result = mysqli_query($conexao, $sql);
    $rs = $result ? mysqli_fetch_assoc($result) : null;

    if (!$rs || !password_verify($actual, $rs['senha'])) {
        echo "A palavra-passe actual esta errada";
        return false;
    }

    $senhaEncriptada = password_hash($nova, PASSWORD_DEFAULT);
    $sql = "update utilizador set senha='{$senhaEncriptada}', mudarSenha=0 where idUtilizador=" . $idUtilizador;
    $result = mysqli_query($conexao, $sql);
    if ($result) {
        $_SESSION['mudarSenha'] = 0;
        registarLog("Alterou a palavra-passe");
        return true;
    }

    echo "Ocorreu um erro ao atualizar a senha: " . mysqli_error($conexao);
    return false;
}


// Pagina para onde o utilizador vai depois de entrar (a partir da pasta html/)
function paginaInicial()
{
    if (isset($_SESSION['perfil']) && $_SESSION['perfil'] == "Motorista") {
        return "motorista/minhas-viagens.php";
    }
    return "dashboard.php";
}
