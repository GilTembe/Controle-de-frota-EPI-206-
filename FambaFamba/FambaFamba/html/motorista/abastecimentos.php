<?php
include_once __DIR__ . '/../../controller/controllerSessao.php';
include_once __DIR__ . '/../../controller/controllerMotorista.php';
include_once __DIR__ . '/../../controller/controllerVeiculo.php';
include_once __DIR__ . '/../../controller/controllerAbastecimento.php';
exigirPermissao('abastecimentos', 'ver');

$mensagem  = '';
$motorista = encontraMotoristaPorUtilizador($_SESSION['idUtilizador']);
$veiculo   = $motorista != null ? encontraVeiculoDoMotorista($motorista->getIdMotorista()) : null;

if (isset($_POST['guardar'])) {
    exigirPermissao('abastecimentos', 'criar');
    if ($motorista == null || $veiculo == null) {
        $mensagem = 'Ainda não tem um veículo atribuído. Fale com o administrador.';
    } elseif ($_POST['dataAbastecimento'] == '') {
        $mensagem = 'Indique a data';
    } else {
        // O veículo e o motorista vêm sempre da conta de quem entrou
        $abastecimento = new Abastecimento('', $veiculo->getIdVeiculo(), null, $motorista->getIdMotorista(), null, $_POST['dataAbastecimento'], $_POST['litros'], $_POST['custo'], trim($_POST['posto']));
        avisar(capturar('cadastrarAbastecimento', $abastecimento));
        voltarPara('abastecimentos.php');
    }
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$abastecimentos = $motorista != null ? listarAbastecimentosDoMotorista($motorista->getIdMotorista()) : array();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Abastecimentos</title>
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
                <h1 class="titulo-1">ABASTECIMENTOS</h1>
                <?php if (temPermissao('abastecimentos', 'criar') && $veiculo != null) { ?>
                <button class="botao-3" data-bs-target="#modal-novo-abast" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">local_gas_station</span>
                    <span>Novo abastecimento</span>
                </button>
                <?php } ?>
                <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
                <?php } ?>
            </section>
            <section class="seccao-2">
                <div class="caixa-4">
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>DATA DE ABASTECIMENTO</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>LITROS</span></th>
                                <th class="coluna-2" scope="col"><span>CUSTO</span></th>
                                <th class="coluna-2" scope="col"><span>POSTO</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($abastecimentos as $a) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= dataPt($a->getDataAbastecimento()) ?></td>
                                <td class="celula-2"><?= e($a->getMatricula()) ?></td>
                                <td class="celula-3"><?= numeroPt($a->getLitros(), 2) ?> L</td>
                                <td class="celula-3"><?= numeroPt($a->getCusto(), 2) ?> MT</td>
                                <td class="celula-2"><?= e($a->getPosto()) ?></td>
                            </tr>
                            <?php } ?>
                            <?php if (count($abastecimentos) == 0) { ?>
                            <tr class="linha-2"><td class="celula-1" colspan="5">Ainda não registou abastecimentos.</td></tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <?php if ($veiculo != null) { ?>
    <div aria-hidden="true" aria-labelledby="modal-novo-abast-titulo" class="modal fade" id="modal-novo-abast" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-novo-abast-titulo">NOVO ABASTECIMENTO</h2>
                <form class="formulario-1" method="post">
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="n-veiculo"><span>O seu veículo</span></label>
                            <input class="campo-2" id="n-veiculo" type="text" value="<?= e($veiculo->getMatricula()) ?>" readonly />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="n-data"><span>Data</span></label>
                            <input class="campo-2" id="n-data" name="dataAbastecimento" type="date" value="<?= date('Y-m-d') ?>" required />
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="n-litros"><span>Litros</span></label>
                            <input class="campo-2" id="n-litros" name="litros" type="number" min="0" step="0.01" placeholder="60" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="n-custo"><span>Custo (MT)</span></label>
                            <input class="campo-2" id="n-custo" name="custo" type="number" min="0" step="0.01" placeholder="5400" required />
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="n-posto"><span>Posto</span></label>
                        <input class="campo-3" id="n-posto" name="posto" type="text" placeholder="Galp Matola" />
                    </div>
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Cancelar</span></button>
                        <button class="botao-8" name="guardar" type="submit"><span>Registar</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php } ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../js/sessao.js"></script>
</body>

</html>
