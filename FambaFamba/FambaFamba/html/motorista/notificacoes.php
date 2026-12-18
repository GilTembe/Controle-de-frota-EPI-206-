<?php
include_once __DIR__ . '/../../controller/controllerSessao.php';
include_once __DIR__ . '/../../controller/controllerNotificacao.php';
exigirMotorista();

$idUtilizador = (int) $_SESSION['idUtilizador'];

if (isset($_GET['abrir'])) {
    $notificacao = encontraNotificacao($_GET['abrir'], $idUtilizador);
    if ($notificacao != null) {
        marcarNotificacaoLida($notificacao->getIdNotificacao(), $idUtilizador);
        voltarPara(prefixoPasta() . ($notificacao->getLigacao() != '' ? $notificacao->getLigacao() : 'notificacoes.php'));
    }
    voltarPara('notificacoes.php');
}

if (isset($_POST['marcar'])) {
    marcarNotificacaoLida($_POST['id'], $idUtilizador);
    voltarPara('notificacoes.php');
}

if (isset($_POST['marcarTodas'])) {
    marcarTodasLidas($idUtilizador);
    voltarPara('notificacoes.php');
}

$naoLidas     = totalNotificacoes();
$notificacoes = listarNotificacoes($idUtilizador);
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Notificações</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../../css/base.css" rel="stylesheet" />
    <link href="../../css/abastecimentos.css" rel="stylesheet" />
    <link href="../../css/extra.css" rel="stylesheet" />
</head>

<body class="dashboard-canvas com-navbar text-light-on-surface font-body antialiased">
    <div class="caixa-1">
        <header class="cabecalho-1 cabecalho-fixo">
            <div class="caixa-2">
                <a class="link-1" href="minhas-viagens.php">
                    <span aria-hidden="true" class="brand-mark">
                        <span class="brand-mark__dot-dark"></span>
                        <span class="brand-mark__dot-red"></span>
                    </span>
                    <span class="texto-1">
                        <span class="texto-2">FAMBA</span>
                        <span class="texto-2">FAMBA</span>
                    </span>
                </a>
                <input aria-label="Abrir ou fechar o menu" class="menu-check" id="menu-abrir" type="checkbox" />
                <label class="menu-botao" for="menu-abrir">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">menu</span>
                    <span>Menu</span>
                </label>
                <nav aria-label="Navegação" class="menu-1">
                    <?php menuMotorista(); ?>
                </nav>
                <!-- <div class="caixa-3">
                    <span class="botao-2 avatar" title="<?= e($_SESSION['nome']) ?> · Motorista"><?= e(iniciais($_SESSION['nome'])) ?></span>
                </div> -->
            </div>
        </header>
        <main class="principal-1">
            <section class="seccao-1">
                <h1 class="titulo-1">NOTIFICAÇÕES</h1>
                <?php if ($naoLidas > 0) { ?>
                <form method="post" style="display:contents">
                    <button class="botao-3" name="marcarTodas" type="submit"><span aria-hidden="true" class="material-symbols-outlined texto-3">done_all</span><span>Marcar todas como lidas</span></button>
                </form>
                <?php } ?>
            </section>
            <section class="seccao-2">
                <div class="caixa-4">
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>DATA</span></th>
                                <th class="coluna-2" scope="col"><span>NOTIFICAÇÃO</span></th>
                                <th class="coluna-2" scope="col"><span>ESTADO</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($notificacoes as $n) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= date('d/m/Y H:i', strtotime($n->getDataCriacao())) ?></td>
                                <td class="celula-2"><?= $n->getLida() ? e($n->getMensagem()) : '<strong>' . e($n->getMensagem()) . '</strong>' ?></td>
                                <td class="celula-4"><span class="estado <?= $n->getLida() ? 'estado--concluida' : 'estado--agendada' ?>"><?= $n->getLida() ? 'Lida' : 'Nova' ?></span></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <a aria-label="Abrir" class="botao-6" href="notificacoes.php?abrir=<?= $n->getIdNotificacao() ?>" title="Abrir"><span aria-hidden="true" class="material-symbols-outlined texto-3">open_in_new</span></a>
                                    <?php if (!$n->getLida()) { ?>
                                    <form method="post" style="display:contents"><input name="id" type="hidden" value="<?= $n->getIdNotificacao() ?>" /><button aria-label="Marcar como lida" class="botao-6" name="marcar" title="Marcar como lida" type="submit"><span aria-hidden="true" class="material-symbols-outlined texto-3">done</span></button></form>
                                    <?php } ?>
                                </div></td>
                            </tr>
                            <?php } ?>
                            <?php if (count($notificacoes) == 0) { ?>
                            <tr class="linha-2"><td class="celula-1" colspan="4">Não tem notificações.</td></tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/sessao.js"></script>
</body>

</html>
