<?php
include_once __DIR__ . '/../controller/controllerSessao.php';

// Quem chega ao ecrã de entrada fica sempre sem sessão: é preciso entrar de novo
semCache();
terminarSessao();

$erro = '';
if (isset($_POST['entrar'])) {
    // Se os dados estiverem certos, login() redirecciona e a página termina aqui
    $erro = capturar('login', trim($_POST['identificador']), $_POST['senha']);
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA Entrar</title>


    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />


    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/login.css" rel="stylesheet" />
    <link href="../css/extra.css" rel="stylesheet" />
</head>

<body class="bg-light-surface text-light-on-surface font-body antialiased" data-pagina="login">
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
                    <h1 class="titulo-1">ENTRAR</h1>
                    <p class="paragrafo-1">Use as suas credenciais para aceder ao sistema.</p>
                    <?php if ($erro != '') { ?>
                <p class="x-nota"><?= e($erro) ?></p>
            <?php } ?>

                </div>

                <form class="formulario-1" method="post">

                    <div class="caixa-3">
                        <label class="rotulo-1" for="login-email">
                            <span>E-mail ou nome de utilizador</span>
                        </label>
                        <input autocomplete="username" class="campo-1" id="login-email" name="identificador" type="text" required />
                    </div>

                    <div class="caixa-3">
                        <label class="rotulo-1" for="login-password">
                            <span>Palavra-passe</span>
                        </label>
                        <div class="caixa-4">
                            <input autocomplete="current-password" class="campo-2" id="login-password" name="senha" type="password" required />
                            <button aria-label="Mostrar palavra-passe" class="botao-1" id="toggle-password" type="button">
                                <span aria-hidden="true" class="material-symbols-outlined texto-2">visibility</span>
                            </button>
                        </div>
                    </div>

                    <a class="link-recuperar" href="recuperar-senha.php">Recuperar palavra-passe</a>

                    <div class="caixa-5">

                        <button class="botao-2" name="entrar" type="submit">
                            <span>Entrar</span>
                        </button>
                    </div>
                </form>

                

                <a class="link-2" href="index.html">
                    <span aria-hidden="true" class="material-symbols-outlined texto-2">arrow_back</span>
                    <span>Voltar ao início</span>
                </a>
            </section>
        </main>

        <div aria-hidden="true" class="caixa-6"></div>
    </div>
    
    <script src="../js/botoes.js"></script>
</body>

</html>