<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerLog.php';
exigirPermissao('logs', 'ver');

$pesquisa = trim($_GET['pesquisa'] ?? '');
$logs     = $pesquisa != '' ? pesquisarLog($pesquisa) : listarLogs();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Logs</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/logs.css" rel="stylesheet" />
    <link href="../css/extra.css" rel="stylesheet" />
</head>

<body class="dashboard-canvas com-navbar text-light-on-surface font-body antialiased">
    <div class="caixa-1">
        <header class="cabecalho-1 cabecalho-fixo">
            <div class="caixa-2">
                <a class="link-1" href="dashboard.php">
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
                    <?php menuAdmin(); ?>
                </nav>
            </div>
        </header>
        <main class="principal-1">
            <section class="seccao-1">
                <h1 class="titulo-1">LOGS</h1>
            </section>
            <section class="seccao-2">
                <div class="caixa-4">
                    <div class="caixa-2">
                        <form class="caixa-5" method="get">
                            <span aria-hidden="true" class="material-symbols-outlined texto-4">search</span>
                            <input aria-label="Pesquisar nos logs" class="campo-1" name="pesquisa" placeholder="Pesquisar nos logs" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>DATA E HORA</span></th>
                                <th class="coluna-2" scope="col"><span>UTILIZADOR</span></th>
                                <th class="coluna-2" scope="col"><span>PERFIL</span></th>
                                <th class="coluna-2" scope="col"><span>ACÇÃO</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($logs as $l) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= date('d/m/Y H:i', strtotime($l->getDataAccao())) ?></td>
                                <td class="celula-2"><?= e($l->getNomeUtilizador()) ?></td>
                                <td class="celula-2"><?= e($l->getNomePerfil()) ?></td>
                                <td class="celula-2"><?= e($l->getAccao()) ?></td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- <p class="x-nota">Mostra as 500 acções mais recentes.</p> -->
                </div>
            </section>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>
