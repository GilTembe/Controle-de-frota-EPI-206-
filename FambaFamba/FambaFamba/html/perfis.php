<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerPerfil.php';
exigirPermissao('perfis', 'ver');

$pode = temPermissao('perfis', 'editar');

if (isset($_POST['guardar'])) {
    exigirPermissao('perfis', 'editar');
    $codigos = isset($_POST['permissoes']) ? $_POST['permissoes'] : array();
    avisar(capturar('gravarPermissoesPerfil', $_POST['idPerfil'], $codigos));
    voltarPara('perfis.php?aba=' . (int) $_POST['idPerfil']);
}

$mensagem = lerAviso();

// Perfis pela ordem: Administrador geral, Administrador, Motorista
$perfis = listarPerfil();
$ordem  = array('Administrador geral' => 1, 'Administrador' => 2, 'Motorista' => 3);
usort($perfis, function ($a, $b) use ($ordem) {
    return ($ordem[$a->getNomePerfil()] ?? 99) <=> ($ordem[$b->getNomePerfil()] ?? 99);
});

$abaActiva = (int) ($_GET['aba'] ?? 0);
$ids = array();
foreach ($perfis as $p) {
    array_push($ids, $p->getIdPerfil());
}
if (!in_array($abaActiva, $ids) && count($ids) > 0) {
    $abaActiva = $ids[0];
}

// $mapa['veiculos']['ver'] = codigo da permissao
$mapa = array();
foreach (listarPermissoes() as $perm) {
    $mapa[$perm['modulo']][$perm['accao']] = $perm['codigoPermissao'];
}

$modulos = array(
    'veiculos' => 'Veículos',
    'motoristas' => 'Motoristas',
    'viagens' => 'Viagens',
    'abastecimentos' => 'Abastecimentos',
    'manutencoes' => 'Manutenções',
    'utilizadores' => 'Utilizadores',
    'perfis' => 'Perfis',
    'logs' => 'Logs',
);
$accoes = array('ver' => 'VER', 'criar' => 'CRIAR', 'editar' => 'EDITAR', 'remover' => 'REMOVER');

// O Motorista so usa a sua area (as suas viagens e os seus abastecimentos)
$soMotorista = array('viagens' => array('ver'), 'abastecimentos' => array('ver', 'criar'));
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Perfis</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/perfis.css" rel="stylesheet" />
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
                <h1 class="titulo-1">PERFIS</h1>
                <?php if ($mensagem != '') { ?>
                <p class="x-nota"><?= e($mensagem) ?></p>
                <?php } ?>
            </section>
            <style>
            <?php foreach ($perfis as $p) { $i = $p->getIdPerfil(); ?>
            #aba-p<?= $i ?>:checked ~ .abas-lista label[for="aba-p<?= $i ?>"] { background-color: #D90429; border-color: #D90429; color: #fff; }
            #aba-p<?= $i ?>:checked ~ .aba-painel--p<?= $i ?> { display: flex; flex-direction: column; gap: 16px; }
            <?php } ?>
            </style>
            <div class="abas">
                <?php foreach ($perfis as $p) { ?>
                <input <?= $p->getIdPerfil() == $abaActiva ? 'checked' : '' ?> class="aba-radio" id="aba-p<?= $p->getIdPerfil() ?>" name="abas" type="radio" />
                <?php } ?>
                <div class="abas-lista" role="group" aria-label="Perfis">
                    <?php foreach ($perfis as $p) { ?>
                    <label for="aba-p<?= $p->getIdPerfil() ?>"><?= e($p->getNomePerfil()) ?></label>
                    <?php } ?>
                </div>
                <?php foreach ($perfis as $p) { ?>
                <?php
                    $nome   = $p->getNomePerfil();
                    $tem    = permissoesDoPerfil($p->getIdPerfil());
                    $ehGeral = ($nome == 'Administrador geral');
                ?>
                <section class="aba-painel aba-painel--p<?= $p->getIdPerfil() ?>">
                    <p class="x-nota">
                        <?php if ($ehGeral) { ?>
                        
                        <?php } elseif ($nome == 'Motorista') { ?>
                           
                        <?php } else { ?>
                            Marque o que o perfil <?= e($nome) ?> pode fazer em cada módulo.
                        <?php } ?>
                    </p>
                    <form method="post">
                        <input name="idPerfil" type="hidden" value="<?= $p->getIdPerfil() ?>" />
                        <div class="caixa-7">
                            <table class="tabela-1 x-matriz">
                                <thead>
                                    <tr class="linha-1">
                                        <th class="coluna-1" scope="col"><span>MÓDULO</span></th>
                                        <?php foreach ($accoes as $rotulo) { ?>
                                        <th class="coluna-2 centro" scope="col"><span><?= $rotulo ?></span></th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($modulos as $modulo => $titulo) { ?>
                                    <tr class="linha-2">
                                        <td class="celula-1"><?= $titulo ?></td>
                                        <?php foreach ($accoes as $accao => $rotulo) { ?>
                                        <?php
                                            $existe  = isset($mapa[$modulo][$accao]);
                                            $aplica  = $existe && ($nome != 'Motorista' || (isset($soMotorista[$modulo]) && in_array($accao, $soMotorista[$modulo])));
                                            $codigo  = $existe ? $mapa[$modulo][$accao] : 0;
                                            $fixo    = ($ehGeral && $modulo == 'perfis');
                                        ?>
                                        <td class="celula-2 centro">
                                            <?php if ($aplica) { ?>
                                            <input aria-label="<?= $accao . ' ' . $titulo ?>" <?= in_array($codigo, $tem) || $fixo ? 'checked' : '' ?> <?= (!$pode || $fixo) ? 'disabled' : '' ?> name="permissoes[]" type="checkbox" value="<?= $codigo ?>" />
                                            <?php } else { ?>
                                            <span class="nd">—</span>
                                            <?php } ?>
                                        </td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if ($pode) { ?>
                        <div class="x-acoes"><button class="botao-8" name="guardar" type="submit"><span>Guardar permissões</span></button></div>
                        <?php } ?>
                    </form>
                </section>
                <?php } ?>
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/sessao.js"></script>
</body>

</html>
