<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerMotorista.php';
include_once __DIR__ . '/../controller/controllerUtilizador.php';
exigirPermissao('motoristas', 'ver');

$mensagem = '';

if (isset($_POST['guardar'])) {
    exigirPermissao('motoristas', $_POST['id'] == '' ? 'criar' : 'editar');
    $motorista = new Motorista($_POST['id'], $_POST['idUtilizador'] ?? '', null, trim($_POST['numeroCarta']), $_POST['categoria'], null);

    if ($_POST['id'] == '' && $motorista->getIdUtilizador() == '') {
        $mensagem = 'Escolha o motorista (utilizador com o perfil Motorista)';
    } elseif ($motorista->getNumeroCarta() == '') {
        $mensagem = 'Preencha o número da carta';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarMotorista', $motorista);
        } else {
            $resposta = capturar('editarMotorista', $motorista);
        }
        avisar($resposta);
        voltarPara('motoristas.php');
    }
}

if (isset($_POST['remover'])) {
    exigirPermissao('motoristas', 'remover');
    avisar(capturar('removerMotorista', $_POST['id']));
    voltarPara('motoristas.php');
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa     = trim($_GET['pesquisa'] ?? '');
$motoristas   = $pesquisa != '' ? pesquisarMotorista($pesquisa) : listarMotoristas();
$utilizadores = listarPorPerfil('Motorista');
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Motoristas</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/motoristas.css" rel="stylesheet" />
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
                <h1 class="titulo-1">MOTORISTAS</h1>
                <?php if (temPermissao('motoristas', 'criar')) { ?>
                <button class="botao-3" data-novo data-form="#form-motorista" data-bs-target="#modal-motorista" data-bs-toggle="modal" type="button">
                    <span aria-hidden="true" class="material-symbols-outlined texto-3">add</span>
                    <span>Novo motorista</span>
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
                            <input aria-label="Pesquisar motoristas" class="campo-1" name="pesquisa" placeholder="Pesquisar motoristas" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>NOME</span></th>
                                <th class="coluna-2" scope="col"><span>Nº DA CARTA</span></th>
                                <th class="coluna-2" scope="col"><span>CATEGORIA</span></th>
                                <th class="coluna-2" scope="col"><span>VEÍCULO ATRIBUÍDO</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($motoristas as $m) { ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= e($m->getNome()) ?></td>
                                <td class="celula-3"><?= e($m->getNumeroCarta()) ?></td>
                                <td class="celula-2"><?= e($m->getCategoria()) ?></td>
                                <td class="celula-2"><?= e($m->getMatricula()) ?></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <?php if (temPermissao('motoristas', 'editar')) { ?>
                                    <button aria-label="Editar" class="botao-6" data-bs-target="#modal-motorista" data-editar data-form="#form-motorista"
                                        data-id="<?= $m->getIdMotorista() ?>"
                                        data-numero-carta="<?= e($m->getNumeroCarta()) ?>"
                                        data-categoria="<?= e($m->getCategoria()) ?>" data-bs-toggle="modal" title="Editar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></button>
                                    <?php } ?>
                                    <?php if (temPermissao('motoristas', 'remover')) { ?>
                                    <button aria-label="Remover" class="botao-6 botao-perigo" data-bs-target="#modal-remover-mot" data-editar data-form="#form-remover-motorista" data-id="<?= $m->getIdMotorista() ?>" data-bs-toggle="modal" title="Remover" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">delete</span></button>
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
    <div aria-hidden="true" aria-labelledby="modal-motorista-titulo" class="modal fade" id="modal-motorista" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-motorista-titulo">DADOS DO MOTORISTA</h2>
                <form class="formulario-1" id="form-motorista" method="post">
                    <input name="id" type="hidden" value="" />
                    <div class="caixa-11">
                        <label class="rotulo-1" for="m-utilizador"><span>Motorista</span></label>
                        <select class="campo-4" id="m-utilizador" name="idUtilizador">
                            <?php foreach ($utilizadores as $u) { ?>
                                <option value="<?= $u->getIdUtilizador() ?>"><?= e($u->getNome()) ?></option>
                            <?php } ?>
                        </select>
                        <span class="x-nota">Só aparecem utilizadores com o perfil Motorista. Ao editar, o motorista não muda.</span>
                    </div>
                    <div class="caixa-10">
                        <div class="caixa-11">
                            <label class="rotulo-1" for="m-carta"><span>Nº da carta de condução</span></label>
                            <input class="campo-2" id="m-carta" name="numeroCarta" type="text" placeholder="MP-000000" required />
                        </div>
                        <div class="caixa-11">
                            <label class="rotulo-1" for="m-categoria"><span>Categoria</span></label>
                            <select class="campo-4" id="m-categoria" name="categoria"><option>A</option><option>B</option><option>C</option><option>D</option></select>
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
    <div aria-hidden="true" aria-labelledby="modal-remover-mot-titulo" class="modal fade" id="modal-remover-mot" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-remover-mot-titulo">REMOVER MOTORISTA?</h2>
                <p class="x-nota x-nota--normal">O registo de motorista será removido. O utilizador associado não é apagado.</p>
                <form id="form-remover-motorista" method="post">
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
