<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerUtilizador.php';
exigirPermissao('utilizadores', 'ver');

$mensagem = '';
$ehGeral  = ($_SESSION['perfil'] == 'Administrador geral');

if (isset($_POST['guardar'])) {
    exigirPermissao('utilizadores', $_POST['id'] == '' ? 'criar' : 'editar');
    $utilizador = new Utilizador($_POST['id'], trim($_POST['nome']), trim($_POST['bi']), $_POST['dataNascimento'], trim($_POST['endereco']), trim($_POST['email']), trim($_POST['username']), $_POST['idPerfil'], null);

    // So o Administrador geral cria ou altera utilizadores do perfil Administrador geral
    $alvoGeral = false;
    foreach (listarPerfis() as $p) {
        if ($p['nomePerfil'] == 'Administrador geral' && $p['idPerfil'] == $_POST['idPerfil']) {
            $alvoGeral = true;
        }
    }
    if ($_POST['id'] != '') {
        $existente = encontraUtilizador($_POST['id']);
        if ($existente != null && $existente->getNomePerfil() == 'Administrador geral') {
            $alvoGeral = true;
        }
    }

    if ($utilizador->getNome() == '' || $utilizador->getEmail() == '' || $utilizador->getUsername() == '') {
        $mensagem = 'Preencha o nome, o e-mail e o nome de utilizador';
    } elseif ($alvoGeral && !$ehGeral) {
        $mensagem = 'Só o Administrador geral pode gerir utilizadores com esse perfil';
    } else {
        if ($_POST['id'] == '') {
            $resposta = capturar('cadastrarUtilizador', $utilizador);
        } else {
            $resposta = capturar('editarUtilizador', $utilizador);
        }
        avisar($resposta);
        voltarPara('utilizadores.php');
    }
}

if (isset($_POST['remover'])) {
    exigirPermissao('utilizadores', 'remover');
    $existente = encontraUtilizador($_POST['id']);
    if ($existente != null && $existente->getNomePerfil() == 'Administrador geral' && !$ehGeral) {
        $mensagem = 'Só o Administrador geral pode remover esse utilizador';
    } else {
        avisar(capturar('removerUtilizador', $_POST['id']));
        voltarPara('utilizadores.php');
    }
}

if ($mensagem == '') {
    $mensagem = lerAviso();
}

$pesquisa      = trim($_GET['pesquisa'] ?? '');
$utilizadores  = $pesquisa != '' ? pesquisarUtilizador($pesquisa) : listarUtilizadores();
$perfis        = listarPerfis();
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Utilizadores</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/utilizadores.css" rel="stylesheet" />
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
                <h1 class="titulo-1">UTILIZADORES</h1>
                <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
                <?php } ?>
            </section>
            <div class="abas">
                <input checked class="aba-radio" id="aba-listar" name="abas" type="radio" />
                <input class="aba-radio" id="aba-registar" name="abas" type="radio" />
                <div class="abas-lista" role="group" aria-label="Separadores">
                    <label for="aba-listar">Listar utilizadores</label>
                    <?php if (temPermissao('utilizadores', 'criar')) { ?>
                    <label for="aba-registar" data-novo data-form="#form-utilizador">Registar utilizador</label>
                    <?php } ?>
                </div>
                <section class="aba-painel aba-painel--listar">
                    <div class="caixa-2">
                        <form class="caixa-5" method="get">
                            <span aria-hidden="true" class="material-symbols-outlined texto-4">search</span>
                            <input aria-label="Pesquisar utilizadores" class="campo-1" name="pesquisa" placeholder="Pesquisar utilizadores" type="search" value="<?= e($pesquisa) ?>" />
                        </form>
                    </div>
                    <div class="caixa-7">
                        <table class="tabela-1">
                            <thead>
                                <tr class="linha-1">
                                <th class="coluna-1" scope="col"><span>NOME</span></th>
                                <th class="coluna-2" scope="col"><span>UTILIZADOR</span></th>
                                <th class="coluna-2" scope="col"><span>E-MAIL</span></th>
                                <th class="coluna-2" scope="col"><span>PERFIL</span></th>
                                <th class="coluna-3" scope="col"><span>ACÇÕES</span></th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($utilizadores as $u) { ?>
                            <?php $protegido = ($u->getNomePerfil() == 'Administrador geral' && !$ehGeral); ?>
                            <tr class="linha-2">
                                <td class="celula-1"><?= e($u->getNome()) ?></td>
                                <td class="celula-2"><?= e($u->getUsername()) ?></td>
                                <td class="celula-2"><?= e($u->getEmail()) ?></td>
                                <td class="celula-2"><?= e($u->getNomePerfil()) ?></td>
                                <td class="celula-5"><div class="caixa-8">
                                    <?php if (temPermissao('utilizadores', 'editar') && !$protegido) { ?>
                                    <label aria-label="Editar" class="botao-6" for="aba-registar" role="button" data-editar data-form="#form-utilizador"
                                        data-id="<?= $u->getIdUtilizador() ?>"
                                        data-nome="<?= e($u->getNome()) ?>"
                                        data-bi="<?= e($u->getBi()) ?>"
                                        data-data-nascimento="<?= e($u->getDataNascimento()) ?>"
                                        data-endereco="<?= e($u->getEndereco()) ?>"
                                        data-email="<?= e($u->getEmail()) ?>"
                                        data-username="<?= e($u->getUsername()) ?>"
                                        data-id-perfil="<?= $u->getIdPerfil() ?>" tabindex="0" title="Editar"><span aria-hidden="true" class="material-symbols-outlined texto-3">edit</span></label>
                                    <?php } ?>
                                    <?php if (temPermissao('utilizadores', 'remover') && !$protegido) { ?>
                                    <button aria-label="Remover" class="botao-6 botao-perigo" data-bs-target="#modal-remover-util" data-editar data-form="#form-remover-utilizador" data-id="<?= $u->getIdUtilizador() ?>" data-bs-toggle="modal" title="Remover" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">delete</span></button>
                                    <?php } ?>
                                </div></td>
                            </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>
                <section class="aba-painel aba-painel--registar">
                    <h2 class="x-h2">Dados do utilizador</h2>
                    <form class="x-form-solto" id="form-utilizador" method="post">
                        <input name="id" type="hidden" value="" />
                        <div class="form-campo x-larga">
                            <label class="rotulo-1" for="u-nome"><span>Nome completo</span></label>
                            <input class="campo-2" id="u-nome" name="nome" type="text" placeholder="Nome e apelido" required />
                        </div>
                        <div class="form-campo">
                            <label class="rotulo-1" for="u-bi"><span>BI</span></label>
                            <input class="campo-2" id="u-bi" name="bi" type="text" placeholder="Nº do BI" />
                        </div>
                        <div class="form-campo">
                            <label class="rotulo-1" for="u-nasc"><span>Data de nascimento</span></label>
                            <input class="campo-2" id="u-nasc" name="dataNascimento" type="date" />
                        </div>
                        <div class="form-campo x-larga">
                            <label class="rotulo-1" for="u-endereco"><span>Endereço</span></label>
                            <input class="campo-2" id="u-endereco" name="endereco" type="text" placeholder="Bairro, cidade" />
                        </div>
                        <div class="form-campo">
                            <label class="rotulo-1" for="u-email"><span>E-mail</span></label>
                            <input class="campo-2" id="u-email" name="email" type="email" placeholder="nome@empresa.co.mz" required />
                        </div>
                        <div class="form-campo">
                            <label class="rotulo-1" for="u-user"><span>Nome de utilizador</span></label>
                            <input class="campo-2" id="u-user" name="username" type="text" placeholder="Ex.: rtivane" required />
                        </div>
                        <div class="form-campo">
                            <label class="rotulo-1" for="u-perfil"><span>Perfil</span></label>
                            <select class="campo-4" id="u-perfil" name="idPerfil">
                                <?php foreach ($perfis as $p) { ?>
                                    <?php if ($p['nomePerfil'] == 'Administrador geral' && !$ehGeral) { continue; } ?>
                                    <option value="<?= $p['idPerfil'] ?>"><?= e($p['nomePerfil']) ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <p class="x-nota x-larga">Um utilizador novo entra com a palavra-passe 12345678 e tem de a mudar no primeiro acesso.</p>
                        <div class="x-acoes x-larga">
                            <label class="botao-7 x-btn-label" for="aba-listar" role="button" tabindex="0"><span>Cancelar</span></label>
                            <button class="botao-8" name="guardar" type="submit"><span>Guardar utilizador</span></button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-remover-util-titulo" class="modal fade" id="modal-remover-util" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content caixa-9">
                <h2 class="subtitulo-1" id="modal-remover-util-titulo">REMOVER UTILIZADOR?</h2>
                <p class="x-nota x-nota--normal">O utilizador será apagado. Não é possível apagar quem já é motorista.</p>
                <form id="form-remover-utilizador" method="post">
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
