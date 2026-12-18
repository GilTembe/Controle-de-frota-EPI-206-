<?php
include_once __DIR__ . '/../../controller/controllerSessao.php';
exigirMotorista();

$mensagem = '';
if (isset($_POST['guardar'])) {
    ob_start();
    $alterada = alterarSenha($_SESSION['idUtilizador'], $_POST['actual'], $_POST['nova'], $_POST['confirmar']);
    $erro = ob_get_clean();
    if ($alterada) {
        avisar('Palavra-passe alterada com sucesso');
        voltarPara('alterar-senha.php');
    }
    $mensagem = $erro;
}
if ($mensagem == '') {
    $mensagem = lerAviso();
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Alterar palavra-passe</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../../css/base.css" rel="stylesheet" />
    <link href="../../css/alterar-senha.css" rel="stylesheet" />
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
                    <span class="botao-2 avatar" title="Carlos Macuácua · Motorista">CM</span>
                </div> -->
            </div>
        </header>
        <main class="principal-1">
            <section class="seccao-1">
                <h1 class="titulo-1">ALTERAR PALAVRA-PASSE</h1>

            </section>
            <section class="x-painel x-painel--estreito">
            
                <form class="formulario-1" method="post">
                    <div class="caixa-11">
                        <label class="rotulo-1" for="as-actual"><span>Palavra-passe actual</span></label>
                        <div class="x-senha">
                            <input autocomplete="off" class="campo-2" id="as-actual" name="actual" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="x-ver" data-ver="as-actual" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">visibility</span></button>
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="as-nova"><span>Nova palavra-passe</span></label>
                        <div class="x-senha">
                            <input autocomplete="off" class="campo-2" id="as-nova" name="nova" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="x-ver" data-ver="as-nova" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">visibility</span></button>
                        </div>
                    </div>
                    <div class="caixa-11">
                        <label class="rotulo-1" for="as-confirmar"><span>Confirmar nova palavra-passe</span></label>
                        <div class="x-senha">
                            <input autocomplete="off" class="campo-2" id="as-confirmar" name="confirmar" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="x-ver" data-ver="as-confirmar" type="button"><span aria-hidden="true" class="material-symbols-outlined texto-3">visibility</span></button>
                        </div>
                    </div>
                    <p class="x-nota">Use pelo menos 8 caracteres</p>
                    <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
            <?php } ?>

                    <div class="caixa-12">
                        <a class="botao-7" href="minhas-viagens.php"><span>Cancelar</span></a>
                        <button class="botao-8" name="guardar" type="submit"><span>Guardar</span></button>
                    </div>
                </form>
            </section>
        </main>
    </div>

    <script src="../../js/botoes.js"></script>
    <script src="../../js/botoes.js"></script>
    <script src="../../js/sessao.js"></script>
</body>

</html>
