<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerAbastecimento.php';
include_once __DIR__ . '/../controller/controllerVeiculo.php';
include_once __DIR__ . '/../controller/controllerMotorista.php';
exigirPermissao('abastecimentos', 'ver');

$mensagem = '';

if (isset($_POST['guardar'])) {
    exigirPermissao('abastecimentos', $_POST['id'] == '' ? 'criar' : 'editar');
    $abastecimento = new Abastecimento($_POST['id'], $_POST['idVeiculo'] ?? '', null, $_POST['idMotorista'] ?? '', null, $_POST['dataAbastecimento'], $_POST['litros'], $_POST['custo'], trim($_POST['posto']));

    if ($abastecimento->getIdVeiculo() == '' || $abastecimento->getIdMotorista() == '' || $abastecimento->getDataAbastecimento() == '') {
        $mensagem = 'Escolha o veículo, o motorista e a data';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarAbastecimento', $abastecimento);
        } else {
            $resposta = capturar('editarAbastecimento', $abastecimento);
        }
        avisar($resposta);
        voltarPara('abastecimentos.php');
    }
}

if (isset($_POST['remover'])) {
    exigirPermissao('abastecimentos', 'remover');
    avisar(capturar('removerAbastecimento', $_POST['id']));
    voltarPara('abastecimentos.php');
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa       = trim($_GET['pesquisa'] ?? '');
$abastecimentos = $pesquisa != '' ? pesquisarAbastecimento($pesquisa) : listarAbastecimentos();
$veiculos       = listarVeiculos();
$motoristas     = listarMotoristas();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Abastecimentos</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/abastecimentos.css" rel="stylesheet" />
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
                <h1 class="titulo-1">ABASTECIMENTOS</h1>
                <?php if (temPermissao('abastecimentos', 'criar')) { ?>
                <button class="botao-3" data-novo data-form="#form-abastecimento" data-bs-target="#modal-abastecimento" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">add</span>
                    <span>Registar abastecimento</span>
                </button>
                <?php } ?>
                <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
                <?php } ?>
            </section>
            <section class="seccao-2">
                <div class="caixa-4">
                    <div class="caixa-2">
                        <form class="caixa-5" method="get">
                            <span aria-hidden="true" class="material-symbols-outlined texto-4">search</span>
                            <input aria-label="Pesquisar abastecimentos" class="campo-1" name="pesquisa" placeholder="Pesquisar abastecimentos" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>DATA DE ABASTECIMENTO</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>MOTORISTA</span></th>
                                <th class="coluna-2" scope="col"><span>LITROS</span></th>
                                <th class="coluna-2" scope="col"><span>CUSTO</span></th>
                                <th class="coluna-2" scope="col"><span>POSTO</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($abastecimentos as $a) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= dataPt($a->getDataAbastecimento()) ?></td>
                                <td class="celula-2"><?= e($a->getMatricula()) ?></td>
                                <td class="celula-2"><?= e($a->getNomeMotorista()) ?></td>
                                <td class="celula-3"><?= numeroPt($a->getLitros(), 2) ?> L</td>
                                <td class="celula-3"><?= numeroPt($a->getCusto(), 2) ?> MT</td>
                                <td class="celula-2"><?= e($a->getPosto()) ?></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <?php if (temPermissao('abastecimentos', 'editar')) { ?>
                                    <button aria-label="Editar" class="botao-6" data-bs-target="#modal-abastecimento" data-editar data-form="#form-abastecimento"
                                        data-id="<?= $a->getIdAbastecimento() ?>"
                                        data-id-veiculo="<?= $a->getIdVeiculo() ?>"
                                        data-id-motorista="<?= $a->getIdMotorista() ?>"
                                        data-data-abastecimento="<?= e($a->getDataAbastecimento()) ?>"
                                        data-litros="<?= e($a->getLitros()) ?>"
                                        data-custo="<?= e($a->getCusto()) ?>"
                                        data-posto="<?= e($a->getPosto()) ?>" data-bs-toggle="modal" title="Editar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></button>
                                    <?php } ?>
                                    <?php if (temPermissao('abastecimentos', 'remover')) { ?>
                                    <button aria-label="Remover" class="botao-6 botao-perigo" data-bs-target="#modal-remover-abast" data-editar data-form="#form-remover-abast" data-id="<?= $a->getIdAbastecimento() ?>" data-bs-toggle="modal" title="Remover" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">delete</span></button>
                                    <?php } ?>
                                </div></td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-abastecimento-titulo" class="modal fade" id="modal-abastecimento" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-abastecimento-titulo">DADOS DO ABASTECIMENTO</h2>
                <form class="formulario-1" id="form-abastecimento" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-veiculo"><span>Veículo</span></label>
                            <select class="campo-4" id="a-veiculo" name="idVeiculo" required>
                                <?php foreach ($veiculos as $v) { ?>
                                    <option value="<?= $v->getIdVeiculo() ?>"><?= e($v->getMatricula()) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-motorista"><span>Motorista</span></label>
                            <select class="campo-4" id="a-motorista" name="idMotorista" required>
                                <?php foreach ($motoristas as $m) { ?>
                                    <option value="<?= $m->getIdMotorista() ?>"><?= e($m->getNome()) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-data"><span>Data</span></label>
                            <input class="campo-2" id="a-data" name="dataAbastecimento" type="date" value="<?= date('Y-m-d') ?>" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-litros"><span>Litros</span></label>
                            <input class="campo-2" id="a-litros" name="litros" type="number" min="0" step="0.01" placeholder="60" required />
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-custo"><span>Custo (MT)</span></label>
                            <input class="campo-2" id="a-custo" name="custo" type="number" min="0" step="0.01" placeholder="5400" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="a-posto"><span>Posto</span></label>
                            <input class="campo-3" id="a-posto" name="posto" type="text" placeholder="Galp Matola" />
                        </div>
                    </div>
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Cancelar</span></button>
                        <button class="botao-8" name="guardar" type="submit"><span>Guardar</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-remover-abast-titulo" class="modal fade" id="modal-remover-abast" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-remover-abast-titulo">REMOVER ABASTECIMENTO?</h2>
                <p class="x-nota x-nota--normal">O registo será removido da lista e do relatório do veículo.</p>
                <form id="form-remover-abast" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Voltar</span></button>
                        <button class="botao-8" name="remover" type="submit"><span>Remover</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/formularios.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>
