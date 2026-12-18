<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
exigirLogin();

// Quem ja mudou a palavra-passe nao precisa desta pagina
if (empty($_SESSION['mudarSenha'])) {
    voltarPara(paginaInicial());
}

$erro = '';
if (isset($_POST['guardar'])) {
    ob_start();
    $alterada = alterarSenha($_SESSION['idUtilizador'], $_POST['actual'], $_POST['nova'], $_POST['confirmar']);
    $erro = ob_get_clean();
    if ($alterada) {
        avisar('Palavra-passe alterada com sucesso');
        voltarPara(paginaInicial());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Primeiro acesso</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/recuperar-senha.css" rel="stylesheet" />
    <link href="../css/extra.css" rel="stylesheet" />
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="caixa-1">

        <div aria-hidden="true" class="corner-accent--bottom-left"></div>

        <header class="cabecalho-1">
            <a class="link-1" href="index.html">
                <span aria-hidden="true" class="brand-mark">
                    <span class="brand-mark__dot-dark"></span>
                    <span class="brand-mark__dot-red"></span>
                </span>
                <span class="texto-1">FAMBA FAMBA</span>
            </a>
        </header>

        <main class="principal-1">
            <section class="seccao-1">
                <div class="caixa-2">
                    <h1 class="titulo-1 x-titulo-longo">PRIMEIRO ACESSO</h1>
                    <p class="paragrafo-1">Por segurança, defina a sua própria palavra-passe antes de continuar. É obrigatório no primeiro início de sessão.</p>
                </div>

                <form class="formulario-1" method="post">
                    <div class="caixa-3">
                        <label class="rotulo-1" for="pa-actual"><span>Palavra-passe actual 12345678</span></label>
                        <div class="caixa-4">
                            <input autocomplete="current-password" class="campo-2" id="pa-actual" name="actual" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="botao-1" data-ver="pa-actual" type="button">
                                <span aria-hidden="true" class="material-symbols-outlined texto-2">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="caixa-3">
                        <label class="rotulo-1" for="pa-nova"><span>Nova palavra-passe</span></label>
                        <div class="caixa-4">
                            <input autocomplete="new-password" class="campo-2" id="pa-nova" name="nova" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="botao-1" data-ver="pa-nova" type="button">
                                <span aria-hidden="true" class="material-symbols-outlined texto-2">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="caixa-3">
                        <label class="rotulo-1" for="pa-confirmar"><span>Confirmar nova palavra-passe</span></label>
                        <div class="caixa-4">
                            <input autocomplete="new-password" class="campo-2" id="pa-confirmar" name="confirmar" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="botao-1" data-ver="pa-confirmar" type="button">
                                <span aria-hidden="true" class="material-symbols-outlined texto-2">visibility</span>
                            </button>
                        </div>
                    </div>
                    <p class="x-nota">Use pelo menos 8 caracteres</p>
                    <?php if ($erro != '') { ?>
                <p class="x-nota"><?= e($erro) ?></p>
            <?php } ?>

                    <div class="caixa-5">
                        <button class="botao-2" name="guardar" type="submit"><span>Guardar e continuar</span></button>
                    </div>
                </form>

                <a class="link-2" href="logout.php">
                    <span aria-hidden="true" class="material-symbols-outlined texto-2">arrow_back</span>
                    <span>Sair</span>
                </a>
            </section>
        </main>

        <div aria-hidden="true" class="caixa-6"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/botoes.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>
