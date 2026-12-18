<?php
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function avisar($mensagem)
{
    $_SESSION['aviso'] = $mensagem;
}

function lerAviso()
{
    $mensagem = $_SESSION['aviso'] ?? '';
    unset($_SESSION['aviso']);
    return $mensagem;
}

function voltarPara($pagina)
{
    header('Location: ' . $pagina);
    exit;
}

function capturar($funcao, ...$argumentos)
{
    ob_start();
    $funcao(...$argumentos);
    return ob_get_clean();
}

function dataPt($data)
{
    if ($data == null || $data == '') {
        return '—';
    }
    return date('d/m/Y', strtotime($data));
}

function numeroPt($numero, $decimais = 0)
{
    return number_format((float) $numero, $decimais, ',', ' ');
}

function ligacaoMenu($pagina, $icone, $texto, $atual, $classeExtra = '')
{
    $ativo = ($pagina == $atual);
    $classe = ($ativo ? 'link-2' : 'link-3') . $classeExtra;
    echo '<a ' . ($ativo ? 'aria-current="page" ' : '') . 'class="' . $classe . '" href="' . $pagina . '">'
        . '<span aria-hidden="true" class="material-symbols-outlined texto-3">' . $icone . '</span>'
        . '<span>' . $texto . '</span></a>' . "\n";
}

function menuAdmin()
{
    $atual = basename($_SERVER['SCRIPT_NAME']);
    if ($atual == 'relatorio-veiculo.php') {
        $atual = 'veiculos.php';
    }

    $links = array(
        array('dashboard.php', 'home', 'Início', '', ''),
        array('veiculos.php', 'directions_car', 'Veículos', 'veiculos', 'ver'),
        array('motoristas.php', 'person', 'Motoristas', 'motoristas', 'ver'),
        array('viagens.php', 'route', 'Viagens', 'viagens', 'ver'),
        array('abastecimentos.php', 'local_gas_station', 'Abastecimentos', 'abastecimentos', 'ver'),
        array('manutencoes.php', 'build', 'Manutenções', 'manutencoes', 'ver'),
        array('utilizadores.php', 'group', 'Utilizadores', 'utilizadores', 'ver'),
        array('perfis.php', 'admin_panel_settings', 'Perfis', 'perfis', 'ver'),
        array('logs.php', 'history', 'Logs', 'logs', 'ver'),
        array('alterar-senha.php', 'key', 'Alterar palavra-passe', '', ''),
    );

    foreach ($links as $l) {
        if ($l[3] != '' && !temPermissao($l[3], $l[4])) {
            continue;
        }
        ligacaoMenu($l[0], $l[1], $l[2], $atual);
    }
    ligacaoSino($atual);
    ligacaoMenu('logout.php', 'logout', 'Sair', $atual, ' link-sair');
}

function menuDashboard()
{
    $links = array(
        array('dashboard.php', 'Início', '', ''),
        array('veiculos.php', 'Veículos', 'veiculos', 'ver'),
        array('motoristas.php', 'Motoristas', 'motoristas', 'ver'),
        array('viagens.php', 'Viagens', 'viagens', 'ver'),
        array('abastecimentos.php', 'Abastecimentos', 'abastecimentos', 'ver'),
        array('manutencoes.php', 'Manutenções', 'manutencoes', 'ver'),
        array('utilizadores.php', 'Utilizadores', 'utilizadores', 'ver'),
        array('perfis.php', 'Perfis', 'perfis', 'ver'),
        array('logs.php', 'Logs', 'logs', 'ver'),
        array('alterar-senha.php', 'Alterar palavra-passe', '', ''),
        array('logout.php', 'Sair', '', ''),
    );
    $atual = basename($_SERVER['SCRIPT_NAME']);

    foreach ($links as $l) {
        if ($l[0] == 'logout.php') {
            echo '<a href="notificacoes.php"' . ($atual == 'notificacoes.php' ? ' aria-current="page"' : '') . '>Notificações' . (totalNotificacoes() > 0 ? ' (' . totalNotificacoes() . ')' : '') . '</a>' . "\n";
        }
        if ($l[2] != '' && !temPermissao($l[2], $l[3])) {
            continue;
        }
        echo '<a href="' . $l[0] . '"' . ($l[0] == $atual ? ' aria-current="page"' : '') . '>' . $l[1] . '</a>' . "\n";
    }
}

function menuMotorista()
{
    $atual = basename($_SERVER['SCRIPT_NAME']);

    if (temPermissao('viagens', 'ver')) {
        ligacaoMenu('minhas-viagens.php', 'route', 'As minhas viagens', $atual);
    }
    if (temPermissao('abastecimentos', 'ver')) {
        ligacaoMenu('abastecimentos.php', 'local_gas_station', 'Abastecimentos', $atual);
    }
    ligacaoSino($atual);
    ligacaoMenu('alterar-senha.php', 'key', 'Alterar palavra-passe', $atual);
    ligacaoMenu('../logout.php', 'logout', 'Sair', $atual, ' link-sair');
}

function iniciais($nome)
{
    $partes = preg_split('/\s+/', trim((string) $nome));
    $letras = mb_substr($partes[0], 0, 1);
    if (count($partes) > 1) {
        $letras .= mb_substr($partes[count($partes) - 1], 0, 1);
    }
    return mb_strtoupper($letras);
}

function totalNotificacoes()
{
    static $total = null;
    if ($total === null) {
        include_once __DIR__ . '/../controller/controllerNotificacao.php';
        $total = 0;
        if (isset($_SESSION['idUtilizador'])) {
            sincronizarNotificacoes($_SESSION['idUtilizador']);
            $total = contarNotificacoesNaoLidas($_SESSION['idUtilizador']);
        }
    }
    return $total;
}

function ligacaoSino($atual)
{
    $ativo = ($atual == 'notificacoes.php');
    $total = totalNotificacoes();
    $selo = $total > 0 ? '<span style="background:#D90429;color:#fff;border-radius:999px;padding:0 7px;font-size:.75rem;font-weight:600;margin-left:6px">' . $total . '</span>' : '';
    echo '<a ' . ($ativo ? 'aria-current="page" ' : '') . 'class="' . ($ativo ? 'link-2' : 'link-3') . '" href="notificacoes.php">'
        . '<span aria-hidden="true" class="material-symbols-outlined texto-3">notifications</span>'
        . '<span>Notificações</span>' . $selo . '</a>' . "\n";
}
