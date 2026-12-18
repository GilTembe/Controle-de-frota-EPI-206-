<?php
include_once __DIR__ . '/../../controller/controllerSessao.php';
include_once __DIR__ . '/../../controller/controllerMotorista.php';
include_once __DIR__ . '/../../controller/controllerViagem.php';
exigirPermissao('viagens', 'ver');

$mensagem  = lerAviso();
$motorista = encontraMotoristaPorUtilizador($_SESSION['idUtilizador']);
$todas     = $motorista != null ? listarViagensDoMotorista($motorista->getIdMotorista()) : array();

$filtro = $_GET['filtro'] ?? 'todas';
$viagens = array();
$emCurso = null;
foreach ($todas as $t) {
    if ($t->getEstado() == 'Em curso' && $emCurso == null) {
        $emCurso = $t;
    }
    if ($filtro == 'realizar' && $t->getEstado() == 'Concluida') {
        continue;
    }
    if ($filtro == 'concluidas' && $t->getEstado() != 'Concluida') {
        continue;
    }
    array_push($viagens, $t);
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · As minhas viagens</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../../css/base.css" rel="stylesheet" />
    <link href="../../css/viagens.css" rel="stylesheet" />
    <link href="../../css/minha-rota.css" rel="stylesheet" />
    <link href="../../css/extra.css" rel="stylesheet" />
    <style>
    span.estado { border-radius: 0 !important; padding: 6px 14px !important; }

    span.estado.estado--curso     { background: #D90429 !important; color: #fff !important; }
    span.estado.estado--concluida { background: #1B7A3E !important; color: #fff !important; }
    span.estado.estado--agendada  { background: #5F5B5B !important; color: #fff !important; }
    </style>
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
        
            <section class="seccao-2">
                <div class="caixa-4">
                    <h2 class="rota-lista-titulo">TODAS AS MINHAS VIAGENS</h2>
                    <!-- <div aria-label="Filtrar viagens" class="caixa-6 x-so-pilulas" role="group">
                        <a class="filter-pill <?= $filtro == 'todas' ? 'botao-4' : 'botao-5' ?>" href="minhas-viagens.php"><span>Todas</span></a>
                        <a class="filter-pill <?= $filtro == 'realizar' ? 'botao-4' : 'botao-5' ?>" href="minhas-viagens.php?filtro=realizar"><span>A realizar</span></a>
                        <a class="filter-pill <?= $filtro == 'concluidas' ? 'botao-4' : 'botao-5' ?>" href="minhas-viagens.php?filtro=concluidas"><span>Concluídas</span></a>
                    </div> -->
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>VIAGEM</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>ESTADO</span></th>
                                <th class="coluna-2" scope="col"><span>KM INICIAL</span></th>
                                <th class="coluna-2" scope="col"><span>KM PERCORRIDO</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($viagens as $t) { ?>
                            <?php $classe = array('Concluida' => 'concluida', 'Em curso' => 'curso', 'A realizar' => 'agendada')[$t->getEstado()]; ?>
                            <tr class="linha-2">
                                <td class="celula-1"><span class="x-duplo"><strong><?= e($t->getOrigem() . ' → ' . $t->getDestino()) ?></strong><span><?= dataPt($t->getDataInicio()) ?></span></span></td>
                                <td class="celula-2"><?= e($t->getMatricula()) ?></td>
                                <td class="celula-4"><span class="estado estado--<?= $classe ?>"><?= $t->getEstado() == 'Concluida' ? 'Concluída' : e($t->getEstado()) ?></span></td>
                                <td class="celula-3"><?= $t->getKmInicial() === null ? '—' : numeroPt($t->getKmInicial()) . ' km' ?></td>
                                <td class="celula-3"><?= $t->getKmFinal() !== null && $t->getKmInicial() !== null ? numeroPt($t->getKmFinal() - $t->getKmInicial()) . ' km' : '—' ?></td>
                            </tr>
                            <?php } ?>
                            <?php if (count($viagens) == 0) { ?>
                            <tr class="linha-2"><td class="celula-1" colspan="5">Não há viagens para mostrar.</td></tr>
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