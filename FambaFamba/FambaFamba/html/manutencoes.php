<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerManutencoes.php';
include_once __DIR__ . '/../controller/controllerVeiculo.php';
exigirPermissao('manutencoes', 'ver');

$mensagem = '';

if (isset($_POST['guardar'])) {
    exigirPermissao('manutencoes', $_POST['id'] == '' ? 'criar' : 'editar');
    $manutencao = new Manutencao($_POST['id'], $_POST['idVeiculo'] ?? '', null, $_POST['tipo'], trim($_POST['descricao']), $_POST['dataPrevista'], null, null, null, 'Agendada');

    if ($manutencao->getIdVeiculo() == '' || $manutencao->getDataPrevista() == '') {
        $mensagem = 'Escolha o veículo e a data prevista';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarManutencao', $manutencao);
        } else {
            $resposta = capturar('editarManutencao', $manutencao);
        }
        avisar($resposta);
        voltarPara('manutencoes.php');
    }
}

if (isset($_POST['efectuar'])) {
    exigirPermissao('manutencoes', 'editar');
    $manutencao = new Manutencao($_POST['id'], null, null, null, null, null, $_POST['dataExecucao'], trim($_POST['custo']), trim($_POST['observacoes']), null);
    avisar(capturar('efectuarManutencao', $manutencao));
    voltarPara('manutencoes.php');
}

if (isset($_POST['cancelar'])) {
    exigirPermissao('manutencoes', 'remover');
    avisar(capturar('cancelarManutencao', $_POST['id']));
    voltarPara('manutencoes.php');
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa    = trim($_GET['pesquisa'] ?? '');
$manutencoes = $pesquisa != '' ? pesquisarManutencao($pesquisa) : listarManutencoes();
$veiculos    = listarVeiculos();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Manutenções</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/manutencoes.css" rel="stylesheet" />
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
                <h1 class="titulo-1">MANUTENÇÕES</h1>
                <?php if (temPermissao('manutencoes', 'criar')) { ?>
                <button class="botao-3" data-novo data-form="#form-agendar" data-bs-target="#modal-agendar" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">event</span>
                    <span>Agendar manutenção</span>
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
                            <input aria-label="Pesquisar manutenções" class="campo-1" name="pesquisa" placeholder="Pesquisar manutenções" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>TIPO DE MANUTENCAO</span></th>
                                <th class="coluna-2" scope="col"><span>DESCRIÇÃO</span></th>
                                <th class="coluna-2" scope="col"><span>DATA PREVISTA</span></th>
                                <th class="coluna-2" scope="col"><span>CUSTO</span></th>
                                <th class="coluna-2" scope="col"><span>ESTADO</span></th>
                                
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($manutencoes as $m) { ?>
                            <?php $agendada = ($m->getEstado() == 'Agendada'); ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= e($m->getMatricula()) ?></td>
                                <td class="celula-2"><?= e($m->getTipo()) ?></td>
                                <td class="celula-2"><?= e($m->getDescricao()) ?></td>
                                <td class="celula-3"><?= dataPt($m->getDataPrevista()) ?></td>
                                <td class="celula-3"><?= $m->getCusto() === null ? '—' : numeroPt($m->getCusto(), 2) . ' MT' ?></td>
                                <td class="celula-4"><span class="estado estado--<?= strtolower($m->getEstado()) ?>"><?= e($m->getEstado()) ?></span></td>
                                
                                    <?php if ($agendada && temPermissao('manutencoes', 'editar')) { ?>
                                    <button aria-label="Efectuar" class="botao-6" data-bs-target="#modal-efectuar" data-editar data-form="#form-efectuar" data-id="<?= $m->getIdManutencao() ?>" data-bs-toggle="modal" title="Efectuar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">task_alt</span></button>
                                    <button aria-label="Editar" class="botao-6" data-bs-target="#modal-agendar" data-editar data-form="#form-agendar"
                                        data-id="<?= $m->getIdManutencao() ?>"
                                        data-id-veiculo="<?= $m->getIdVeiculo() ?>"
                                        data-tipo="<?= e($m->getTipo()) ?>"
                                        data-descricao="<?= e($m->getDescricao()) ?>"
                                        data-data-prevista="<?= e($m->getDataPrevista()) ?>" data-bs-toggle="modal" title="Editar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></button>
                                    <?php } ?>
                                    <?php if ($agendada && temPermissao('manutencoes', 'remover')) { ?>
                                    <button aria-label="Cancelar manutenção" class="botao-6 botao-perigo" data-bs-target="#modal-cancelar-man" data-editar data-form="#form-cancelar-man" data-id="<?= $m->getIdManutencao() ?>" data-bs-toggle="modal" title="Cancelar manutenção" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">cancel</span></button>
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
    <div aria-hidden="true" aria-labelledby="modal-agendar-titulo" class="modal fade" id="modal-agendar" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-agendar-titulo">AGENDAR MANUTENÇÃO</h2>
                <form class="formulario-1" id="form-agendar" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="g-veiculo"><span>Veículo</span></label>
                            <select class="campo-4" id="g-veiculo" name="idVeiculo" required>
                                <?php foreach ($veiculos as $v) { ?>
                                    <option value="<?= $v->getIdVeiculo() ?>"><?= e($v->getMatricula()) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="g-tipo"><span>Tipo</span></label>
                            <select class="campo-4" id="g-tipo" name="tipo"><option value="Preventiva">Preventiva</option><option value="Correctiva">Correctiva</option></select>
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="g-descricao"><span>Descrição</span></label>
                        <textarea class="x-area" id="g-descricao" name="descricao" placeholder="Ex.: Troca de óleo e filtros" rows="3"></textarea>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="g-data"><span>Data prevista</span></label>
                        <input class="campo-2" id="g-data" name="dataPrevista" type="date" value="<?= date('Y-m-d') ?>" required />
                    </div>
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Cancelar</span></button>
                        <button class="botao-8" name="guardar" type="submit"><span>Agendar</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-efectuar-titulo" class="modal fade" id="modal-efectuar" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-efectuar-titulo">EFECTUAR MANUTENÇÃO</h2>
                <form class="formulario-1" id="form-efectuar" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="e-data"><span>Data de execução</span></label>
                            <input class="campo-2" id="e-data" name="dataExecucao" type="date" value="<?= date('Y-m-d') ?>" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="e-custo"><span>Custo (MT)</span></label>
                            <input class="campo-2" id="e-custo" name="custo" type="number" min="0" step="0.01" placeholder="9800" required />
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="e-obs"><span>Observações</span></label>
                        <textarea class="x-area" id="e-obs" name="observacoes" placeholder="Peças substituídas, oficina, notas…" rows="3"></textarea>
                    </div>
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Cancelar</span></button>
                        <button class="botao-8" name="efectuar" type="submit"><span>Concluir manutenção</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-cancelar-man-titulo" class="modal fade" id="modal-cancelar-man" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-cancelar-man-titulo">CANCELAR MANUTENÇÃO?</h2>
                <form id="form-cancelar-man" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-12">
                        <button class="botao-7" data-bs-dismiss="modal" type="button"><span>Voltar</span></button>
                        <button class="botao-8" name="cancelar" type="submit"><span>Cancelar manutenção</span></button>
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
