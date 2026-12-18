<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerViagem.php';
include_once __DIR__ . '/../controller/controllerVeiculo.php';
include_once __DIR__ . '/../controller/controllerMotorista.php';
exigirPermissao('viagens', 'ver');

$mensagem = '';

if (isset($_POST['guardar'])) {
    exigirPermissao('viagens', $_POST['id'] == '' ? 'criar' : 'editar');
    $viagem = new Viagem($_POST['id'], trim($_POST['origem']), trim($_POST['destino']), $_POST['idVeiculo'] ?? '', null, $_POST['idMotorista'] ?? '', null, $_POST['dataInicio'], $_POST['kmInicial'], null);

    if ($viagem->getOrigem() == '' || $viagem->getDestino() == '' || $viagem->getIdVeiculo() == '' || $viagem->getIdMotorista() == '' || $viagem->getDataInicio() == '') {
        $mensagem = 'Preencha a origem, o destino, o veículo, o motorista e a data de início';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarViagem', $viagem);
        } else {
            $resposta = capturar('editarViagem', $viagem);
        }
        avisar($resposta);
        voltarPara('viagens.php');
    }
}

if (isset($_POST['concluir'])) {
    exigirPermissao('viagens', 'editar');
    avisar(capturar('concluirViagem', $_POST['id'], trim($_POST['kmFinal'])));
    voltarPara('viagens.php');
}

if (isset($_POST['remover'])) {
    exigirPermissao('viagens', 'remover');
    avisar(capturar('removerViagem', $_POST['id']));
    voltarPara('viagens.php');
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa   = trim($_GET['pesquisa'] ?? '');
$viagens    = $pesquisa != '' ? pesquisarViagem($pesquisa) : listarViagens();
$veiculos   = listarVeiculos();
$motoristas = listarMotoristas();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Viagens</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/viagens.css" rel="stylesheet" />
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
                <h1 class="titulo-1">VIAGENS</h1>
                <?php if (temPermissao('viagens', 'criar')) { ?>
                <button class="botao-3" data-novo data-form="#form-viagem" data-bs-target="#modal-viagem" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">add</span>
                    <span>Nova viagem</span>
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
                            <input aria-label="Pesquisar viagens" class="campo-1" name="pesquisa" placeholder="Pesquisar viagens" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>DATA DE INICIO</span></th>
                                <th class="coluna-1" scope="col"><span>ORIGEM</span></th>
                                <th class="coluna-1" scope="col"><span>DESTINO</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>MOTORISTA</span></th>
                                <th class="coluna-2" scope="col"><span>KM INICIAL</span></th>
                                <th class="coluna-2" scope="col"><span>KM FINAL</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($viagens as $t) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= dataPt($t->getDataInicio()) ?></td>
                                <td class="celula-1"><?= e($t->getOrigem()) ?></td>
                                <td class="celula-1"><?= e($t->getDestino()) ?></td>
                                <td class="celula-2"><?= e($t->getMatricula()) ?></td>
                                <td class="celula-2"><?= e($t->getNomeMotorista()) ?></td>
                                <td class="celula-3"><?= $t->getKmInicial() === null ? '—' : numeroPt($t->getKmInicial()) ?></td>
                                <td class="celula-3"><?= $t->getKmFinal() === null ? '—' : numeroPt($t->getKmFinal()) ?></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <?php if (temPermissao('viagens', 'editar')) { ?>
                                    <?php if ($t->getKmFinal() === null) { ?>
                                    <button aria-label="Concluir" class="botao-6" data-bs-target="#modal-concluir" data-editar data-form="#form-concluir"
                                        data-id="<?= $t->getIdViagem() ?>"
                                        data-resumo="<?= e($t->getOrigem() . ' → ' . $t->getDestino() . ' · ' . $t->getMatricula()) ?>"
                                        data-km-inicial="<?= e($t->getKmInicial()) ?>" data-bs-toggle="modal" title="Concluir viagem" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">task_alt</span></button>
                                    <?php } ?>
                                    <button aria-label="Editar" class="botao-6" data-bs-target="#modal-viagem" data-editar data-form="#form-viagem"
                                        data-id="<?= $t->getIdViagem() ?>"
                                        data-origem="<?= e($t->getOrigem()) ?>"
                                        data-destino="<?= e($t->getDestino()) ?>"
                                        data-id-veiculo="<?= $t->getIdVeiculo() ?>"
                                        data-id-motorista="<?= $t->getIdMotorista() ?>"
                                        data-data-inicio="<?= e($t->getDataInicio()) ?>"
                                        data-km-inicial="<?= e($t->getKmInicial()) ?>" data-bs-toggle="modal" title="Editar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></button>
                                    <?php } ?>
                                    <?php if (temPermissao('viagens', 'remover')) { ?>
                                    <button aria-label="Remover" class="botao-6 botao-perigo" data-bs-target="#modal-remover-viagem" data-editar data-form="#form-remover-viagem" data-id="<?= $t->getIdViagem() ?>" data-bs-toggle="modal" title="Remover" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">delete</span></button>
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
    <div aria-hidden="true" aria-labelledby="modal-viagem-titulo" class="modal fade" id="modal-viagem" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-viagem-titulo">DADOS DA VIAGEM</h2>
                <form class="formulario-1" id="form-viagem" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-origem"><span>Origem</span></label>
                            <input class="campo-3" id="t-origem" name="origem" type="text" placeholder="Maputo" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-destino"><span>Destino</span></label>
                            <input class="campo-3" id="t-destino" name="destino" type="text" placeholder="Beira" required />
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-veiculo"><span>Veículo</span></label>
                            <select class="campo-4" id="t-veiculo" name="idVeiculo" required>
                                <?php foreach ($veiculos as $v) { ?>
                                    <option value="<?= $v->getIdVeiculo() ?>"><?= e($v->getMatricula()) ?><?= $v->getActivo() ? '' : ' (desactivado)' ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-motorista"><span>Motorista</span></label>
                            <select class="campo-4" id="t-motorista" name="idMotorista" required>
                                <?php foreach ($motoristas as $m) { ?>
                                    <option value="<?= $m->getIdMotorista() ?>"><?= e($m->getNome()) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-inicio"><span>Data de início</span></label>
                            <input class="campo-2" id="t-inicio" name="dataInicio" type="date" value="<?= date('Y-m-d') ?>" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="t-kmi"><span>Km inicial</span></label>
                            <input class="campo-2" id="t-kmi" name="kmInicial" type="number" min="0" value="" />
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
    <div aria-hidden="true" aria-labelledby="modal-concluir-titulo" class="modal fade" id="modal-concluir" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-concluir-titulo">CONCLUIR VIAGEM</h2>
                <form class="formulario-1" id="form-concluir" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-11">
                        <label class="rotulo-1" for="c-resumo"><span>Viagem</span></label>
                        <input class="campo-3" id="c-resumo" name="resumo" type="text" value="" readonly />
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="c-kmi"><span>Km inicial</span></label>
                            <input class="campo-2" id="c-kmi" name="kmInicial" type="number" value="" readonly />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="c-kmf"><span>Km final</span></label>
                            <input class="campo-2" id="c-kmf" name="kmFinal" type="number" min="0" placeholder="Ex.: 49680" required />
                        </div>
                    </div>
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Cancelar</span></button>
                        <button class="botao-8" name="concluir" type="submit"><span>Concluir viagem</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-remover-viagem-titulo" class="modal fade" id="modal-remover-viagem" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-remover-viagem-titulo">REMOVER VIAGEM?</h2>
                <p class="x-nota x-nota--normal">A viagem será removida da lista. Esta acção fica registada nos logs.</p>
                <form id="form-remover-viagem" method="post">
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
