<?php
include_once __DIR__ . '/../controller/controllerLogin.php';

$mensagem = '';
if (isset($_POST['recuperar'])) {
    $mensagem = capturar('recuperarSenha', trim($_POST['identificador']));
}
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Recuperar palavra-passe</title>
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
                    <h1 class="titulo-1 x-titulo-longo">RECUPERAR PALAVRA-PASSE</h1>
                    <p class="paragrafo-1">A palavra-passe volta a ser 12345678</p>
                    <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
            <?php } ?>

                </div>

                <form class="formulario-1" method="post">
                    <div class="caixa-3">
                        <label class="rotulo-1" for="rec-utilizador"><span>Nome de utilizador ou e-mail</span></label>
                        <input autocomplete="username" class="campo-1" id="rec-utilizador" name="identificador" type="text" required />
                    </div>
                    <div class="caixa-5">
                        <button class="botao-2" name="recuperar" type="submit"><span>Repor palavra-passe</span></button>
                    </div>
                </form>

                <a class="link-2" href="login.php">
                    <span aria-hidden="true" class="material-symbols-outlined texto-2">arrow_back</span>
                    <span>Voltar a entrar</span>
                </a>
            </section>
        </main>

        <div aria-hidden="true" class="caixa-6"></div>
    </div>
    <div aria-hidden="true" aria-labelledby="modal-reposta-titulo" class="modal fade" id="modal-reposta" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content x-modal">
                <span aria-hidden="true" class="x-modal__icone"><span aria-hidden="true" class="material-symbols-outlined texto-2">lock_reset</span></span>
                
                <a class="botao-2 x-modal__botao" href="login.php"><span>Ir para entrar</span></a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/botoes.js"></script>
</body>

</html>
