<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerRelatorio.php';
exigirPermissao('veiculos', 'ver');

// Ler o veiculo e o mes escolhidos no formulario
$idVeiculo = 0;
if (isset($_GET['idVeiculo'])) {
    $idVeiculo = (int) $_GET['idVeiculo'];
}
$mesAno = date('Y-m');
if (isset($_GET['mes']) && strlen($_GET['mes']) == 7) {
    $mesAno = $_GET['mes'];
}
$ano = substr($mesAno, 0, 4);
$mes = substr($mesAno, 5, 2);

$veiculos = listarVeiculos();
$relatorio = null;
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Relatório do veículo</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/relatorio-veiculo.css" rel="stylesheet" />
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
            <section class="seccao-1 x-nao-imprimir">
                <a class="x-link" href="veiculos.php">← Voltar aos veículos</a>
                <form class="x-barra" method="get">
                    <div class="x-mes">
                        <label class="rotulo-1" for="r-veiculo"><span>Veículo</span></label>
                        <select class="campo-4" id="r-veiculo" name="idVeiculo">
                            <?php
                            foreach ($veiculos as $v) {
                                $marcado = '';
                                if ($v->getIdVeiculo() == $idVeiculo) {
                                    $marcado = 'selected';
                                }
                            ?>
                                <option value="<?= $v->getIdVeiculo() ?>" <?= $marcado ?>><?= e($v->getMatricula() . ' · ' . $v->getMarca() . ' ' . $v->getModelo()) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="x-mes">
                        <label class="rotulo-1" for="r-mes"><span>Mês</span></label>
                        <input class="campo-2" id="r-mes" name="mes" type="month" value="<?= e($mesAno) ?>" />
                    </div>
                    <button class="botao-3" type="submit"><span>Ver relatório</span></button>
                    <?php if ($idVeiculo > 0) { ?>
                    <button class="botao-3" data-imprimir type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">print</span><span>Imprimir</span></button>
                    <?php } ?>
                </form>
                <div class="x-nota">
                    <?php
                    // Se o controlador mostrar uma mensagem, ela aparece aqui
                    if ($idVeiculo > 0) {
                        $relatorio = gerarRelatorioVeiculo($idVeiculo, $mes, $ano);
                    }
                    ?>
                </div>
            </section>

            <?php if ($relatorio == null) { ?>
            <p class="x-nota x-nao-imprimir">Escolha o veículo e o mês e carregue em “Ver relatório”.</p>
            <?php
            } else {
                $veic = $relatorio->getVeiculo();

                // Juntar tudo numa lista. A data fica em primeiro para se poder ordenar
                $linhas = array();

                foreach ($relatorio->getViagens() as $t) {
                    $kmSaida = '';
                    if ($t->getKmInicial() !== null) {
                        $kmSaida = numeroPt($t->getKmInicial());
                    }
                    $kmChegada = '';
                    if ($t->getKmFinal() !== null) {
                        $kmChegada = numeroPt($t->getKmFinal());
                    }
                    $linhas[] = array($t->getDataInicio(), $t->getNomeMotorista(), $kmSaida, $kmChegada, $t->getOrigem() . ' → ' . $t->getDestino(), '', '', '');
                }

                foreach ($relatorio->getAbastecimentos() as $a) {
                    $litros = '';
                    if ($a->getLitros() !== null) {
                        $litros = numeroPt($a->getLitros(), 2);
                    }
                    $custo = '';
                    if ($a->getCusto() !== null) {
                        $custo = numeroPt($a->getCusto(), 2);
                    }
                    $linhas[] = array($a->getDataAbastecimento(), $a->getNomeMotorista(), '', '', 'Abastecimento', $a->getPosto(), $litros, $custo);
                }

                foreach ($relatorio->getManutencoes() as $m) {
                    $data = $m->getDataExecucao();
                    if ($data == null) {
                        $data = $m->getDataPrevista();
                    }
                    $custo = '';
                    if ($m->getCusto() !== null) {
                        $custo = numeroPt($m->getCusto(), 2);
                    }
                    $descricao = 'Manutenção ' . $m->getTipo() . ': ' . $m->getDescricao() . ' (' . $m->getEstado() . ')';
                    $linhas[] = array($data, '', '', '', $descricao, '', '', $custo);
                }

                // Ordenar pela data
                sort($linhas);
            ?>
            <h1 class="rel-sr">Relatório de controlo do veículo <?= e($veic->getMatricula()) ?></h1>
            <section aria-label="Relatório de controle de veículos" class="rel-folha">
                <div class="rel-titulo">RELATÓRIO DE CONTROLE DE VEÍCULOS</div>
                <table class="rel-cabecalho">
                    <colgroup><col style="width: 140px" /><col style="width: 140px" /><col style="width: 90px" /><col style="width: 140px" /></colgroup>
                    <tbody>
                        <tr>
                            <th scope="row">VEÍCULO MARCA:</th><td><?= e($veic->getMarca() . ' ' . $veic->getModelo()) ?></td>
                            <th scope="row">PLACAS:</th><td><?= e($veic->getMatricula()) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">MÊS:</th><td><?= $mes . '/' . $ano ?></td>
                            <th scope="row">MOTORISTA:</th><td><?= e($veic->getNomeMotorista()) ?></td>
                        </tr>
                    </tbody>
                </table>
                <div class="rel-rolagem">
                    <table class="rel-tabela">
                        <colgroup>
                            <col style="width: 12%" /><col style="width: 15%" /><col style="width: 8%" /><col style="width: 9%" />
                            <col style="width: 26%" /><col style="width: 12%" /><col style="width: 8%" /><col style="width: 10%" />
                        </colgroup>
                        <thead>
                            <tr>
                                <th scope="col">DATA</th>
                                <th scope="col">CONDUTOR</th>
                                <th scope="col">KM DE SAÍDA</th>
                                <th scope="col">KM DE CHEGADA</th>
                                <th scope="col">FINALIDADE DA UTILIZAÇÃO</th>
                                <th scope="col">ABASTECIMENTO</th>
                                <th scope="col">QTDE. DE LITROS</th>
                                <th scope="col">VALOR DA NOTA</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($linhas as $l) { ?>
                            <tr>
                                <td><?= dataPt($l[0]) ?></td>
                                <td><?= e($l[1]) ?></td>
                                <td class="rel-num"><?= $l[2] ?></td>
                                <td class="rel-num"><?= $l[3] ?></td>
                                <td><?= e($l[4]) ?></td>
                                <td><?= e($l[5]) ?></td>
                                <td class="rel-num"><?= $l[6] ?></td>
                                <td class="rel-num"><?= $l[7] ?></td>
                            </tr>
                            <?php } ?>
                            <?php if (count($linhas) == 0) { ?>
                            <tr><td colspan="8">Sem movimentos neste mês.</td></tr>
                            <?php } ?>
                            <tr>
                                <td colspan="2"><strong>TOTAIS</strong></td>
                                <td class="rel-num" colspan="2"><strong><?= numeroPt($relatorio->getKmRodados()) ?> km</strong></td>
                                <td colspan="2"><strong>Consumo médio: <?= numeroPt($relatorio->getConsumoMedio(), 2) ?> km/L</strong></td>
                                <td class="rel-num"><strong><?= numeroPt($relatorio->getTotalLitros(), 2) ?></strong></td>
                                <td class="rel-num"><strong><?= numeroPt($relatorio->getCustoTotal(), 2) ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- <p class="x-nota">
                    Viagens: <?= $relatorio->getTotalViagens() ?> ·
                    Abastecimentos: <?= $relatorio->getTotalAbastecimentos() ?> (<?= numeroPt($relatorio->getCustoCombustivel(), 2) ?> MT) ·
                    Manutenções: <?= $relatorio->getTotalManutencoes() ?> (<?= numeroPt($relatorio->getCustoManutencao(), 2) ?> MT)
                </p> -->
            </section>
            <?php } ?>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/botoes.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>