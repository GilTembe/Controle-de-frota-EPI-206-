<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerVeiculo.php';
include_once __DIR__ . '/../controller/controllerMotorista.php';
exigirPermissao('veiculos', 'ver');

$mensagem = '';

if (isset($_POST['guardar'])) {
    exigirPermissao('veiculos', $_POST['id'] == '' ? 'criar' : 'editar');
    $veiculo = new Veiculo($_POST['id'], trim($_POST['matricula']), trim($_POST['marca']), trim($_POST['modelo']), $_POST['combustivel'], 0, $_POST['idMotorista'], null, $_POST['validadeSeguro'], $_POST['validadeInspeccao'], 1);

    if ($veiculo->getMatricula() == '' || $veiculo->getMarca() == '' || $veiculo->getModelo() == '') {
        $mensagem = 'Preencha a matrícula, a marca e o modelo';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarVeiculo', $veiculo);
        } else {
            $resposta = capturar('editarVeiculo', $veiculo);
        }
        avisar($resposta);
        voltarPara('veiculos.php');
    }
}

if (isset($_POST['alternar'])) {
    exigirPermissao('veiculos', 'remover');
    avisar(capturar('alternarVeiculo', $_POST['id']));
    voltarPara('veiculos.php');
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa   = trim($_GET['pesquisa'] ?? '');
$veiculos   = $pesquisa != '' ? pesquisarVeiculo($pesquisa) : listarVeiculos();
$motoristas = listarMotoristas();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Veículos</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/veiculos.css" rel="stylesheet" />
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
                <h1 class="titulo-1">VEÍCULOS</h1>
                <?php if (temPermissao('veiculos', 'criar')) { ?>
                <button class="botao-3" data-novo data-form="#form-veiculo" data-bs-target="#modal-veiculo" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">add</span>
                    <span>Novo veículo</span>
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
                            <input aria-label="Pesquisar veículos" class="campo-1" name="pesquisa" placeholder="Pesquisar veículos" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>MATRÍCULA</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO</span></th>
                                <th class="coluna-2" scope="col"><span>COMBUSTÍVEL</span></th>
                                <th class="coluna-2" scope="col"><span>QUILOMETRAGEM</span></th>
                                <th class="coluna-2" scope="col"><span>MOTORISTA</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($veiculos as $v) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= e($v->getMatricula()) ?><?= $v->getActivo() ? '' : ' (desactivado)' ?></td>
                                <td class="celula-2"><?= e($v->getMarca() . ' ' . $v->getModelo()) ?></td>
                                <td class="celula-2"><?= e($v->getCombustivel()) ?></td>
                                <td class="celula-3"><?= numeroPt($v->getQuilometragem()) ?> km</td>
                                <td class="celula-2"><?= e($v->getNomeMotorista()) ?></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <a class="botao-9" href="rastrear-veiculo.php?idVeiculo=<?= $v->getIdVeiculo() ?>" title="Rastrear veículo"><span aria-hidden="true" class="material-symbols-outlined texto-3">my_location</span><span></span></a>
                                    <?php if (temPermissao('veiculos', 'editar')) { ?>
                                    <button aria-label="Editar" class="botao-6" data-bs-target="#modal-veiculo" data-editar data-form="#form-veiculo"
                                        data-id="<?= $v->getIdVeiculo() ?>"
                                        data-matricula="<?= e($v->getMatricula()) ?>"
                                        data-marca="<?= e($v->getMarca()) ?>"
                                        data-modelo="<?= e($v->getModelo()) ?>"
                                        data-combustivel="<?= e($v->getCombustivel()) ?>"
                                        data-id-motorista="<?= e($v->getIdMotorista()) ?>"
                                        data-validade-seguro="<?= e($v->getValidadeSeguro()) ?>"
                                        data-validade-inspeccao="<?= e($v->getValidadeInspeccao()) ?>" data-bs-toggle="modal" title="Editar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></button>
                                    <?php } ?>
                                    <a aria-label="Gerar relatório" class="botao-6" href="relatorio-veiculo.php?idVeiculo=<?= $v->getIdVeiculo() ?>" title="Gerar relatório"><span aria-hidden="true" class="material-symbols-outlined texto-3">summarize</span></a>
                                    <?php if (temPermissao('veiculos', 'remover')) { ?>
                                    <form method="post" style="display:contents"><input name="id" type="hidden" value="<?= $v->getIdVeiculo() ?>" /><button aria-label="Activar ou desactivar" class="botao-6" name="alternar" title="<?= $v->getActivo() ? 'Desactivar' : 'Activar' ?>" type="submit"><span aria-hidden="true" class="material-symbols-outlined texto-3">power_settings_new</span></button></form>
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
    <div aria-hidden="true" aria-labelledby="modal-veiculo-titulo" class="modal fade" id="modal-veiculo" tabindex="-1">
        <div class="modal-dialog modal-largo">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-veiculo-titulo">DADOS DO VEÍCULO</h2>
                <form class="formulario-1" id="form-veiculo" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-matricula"><span>Matrícula</span></label>
                            <input class="campo-2" id="v-matricula" name="matricula" type="text" placeholder="ABC 123 MC" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-marca"><span>Marca</span></label>
                            <input class="campo-3" id="v-marca" name="marca" type="text" required />
                        </div>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-modelo"><span>Modelo</span></label>
                            <input class="campo-3" id="v-modelo" name="modelo" type="text" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-combustivel"><span>Tipo de combustível</span></label>
                            <select class="campo-4" id="v-combustivel" name="combustivel"><option value="Gasóleo">Gasóleo</option><option value="Gasolina">Gasolina</option></select>
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="v-motorista"><span>Motorista atribuído</span></label>
                        <select class="campo-4" id="v-motorista" name="idMotorista">
                            <option value="">Sem motorista</option>
                            <?php foreach ($motoristas as $m) { ?>
                                <option value="<?= $m->getIdMotorista() ?>"><?= e($m->getNome()) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-seguro"><span>Data de Validade do seguro</span></label>
                            <input class="campo-2" id="v-seguro" name="validadeSeguro" type="date" />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="v-inspeccao"><span>Data de Validade da inspecção</span></label>
                            <input class="campo-2" id="v-inspeccao" name="validadeInspeccao" type="date" />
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/formularios.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>