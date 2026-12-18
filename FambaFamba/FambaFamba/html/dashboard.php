<?php
include_once __DIR__ . '/../controller/controllerSessao.php';
include_once __DIR__ . '/../controller/controllerVeiculo.php';
include_once __DIR__ . '/../controller/controllerMotorista.php';
include_once __DIR__ . '/../controller/controllerViagem.php';
include_once __DIR__ . '/../controller/controllerAbastecimento.php';
include_once __DIR__ . '/../controller/controllerManutencoes.php';
exigirAdmin();

$mensagem = lerAviso();
$viagens  = array_slice(listarViagens(), 0, 5);
$veiculos = listarVeiculos();

// estado (como vem do modelo) => [texto no ecrã, classe da cor]
$estados = array(
    'Em curso'   => array('Em curso', 'curso'),
    'Concluida'  => array('Concluída', 'concluida'),
    'A realizar' => array('A realizar', 'realizar'),
);
?>
<!DOCTYPE html>
<html lang="pt-MZ">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>FAMBA FAMBA · Início</title>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&amp;family=Oswald:wght@600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet" />
    <link href="../css/base.css" rel="stylesheet" />
    <link href="../css/motoristas.css" rel="stylesheet" />
    <link href="../css/extra.css" rel="stylesheet" />
    <link href="../css/dashboard.css" rel="stylesheet" />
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

        <main class="principal-1 ini">
            <section class="ini__cabeca">
                <div>
                    <h3 class="ini__titulo">Bem-vindo</h3>
                    
                    <?php if ($mensagem != '') { ?><p class="x-nota"><?= e($mensagem) ?></p><?php } ?>
                </div>
                <?php if (temPermissao('viagens', 'criar')) { ?>
                <a class="ini__botao" href="viagens.php">+ Nova viagem</a>
                <?php } ?>
            </section>

            <section class="ini__cartoes" aria-label="Indicadores da frota">
                <a class="ini__cartao" href="veiculos.php">
                    <span aria-hidden="true" class="material-symbols-outlined ini__icone">local_shipping</span>
                    <span><span class="ini__rotulo">Veículos</span><strong class="ini__valor"><?= contarVeiculosActivos() ?></strong></span>
                </a>
                <a class="ini__cartao" href="motoristas.php">
                    <span aria-hidden="true" class="material-symbols-outlined ini__icone">person</span>
                    <span><span class="ini__rotulo">Motoristas</span><strong class="ini__valor"><?= contarMotoristas() ?></strong></span>
                </a>
                <a class="ini__cartao" href="viagens.php">
                    <span aria-hidden="true" class="material-symbols-outlined ini__icone">route</span>
                    <span><span class="ini__rotulo">Viagens</span><strong class="ini__valor"><?= contarViagens() ?></strong></span>
                </a>
                <a class="ini__cartao" href="abastecimentos.php">
                    <span aria-hidden="true" class="material-symbols-outlined ini__icone">local_gas_station</span>
                    <span><span class="ini__rotulo">Abastecimentos</span><strong class="ini__valor"><?= contarAbastecimentos() ?></strong></span>
                </a>
                <a class="ini__cartao" href="manutencoes.php">
                    <span aria-hidden="true" class="material-symbols-outlined ini__icone">build</span>
                    <span><span class="ini__rotulo">Manutenções</span><strong class="ini__valor"><?= contarManutencoes() ?></strong></span>
                </a>
            </section>

            <section class="ini__painel" aria-label="Viagens recentes">
                <div class="ini__painel-topo">
                    <h2 class="ini__painel-titulo">Viagens recentes</h2>
                </div>

                <div class="ini__tabela-caixa">
                    <table class="ini__tabela">
                        <thead>
                            <tr>
                                <th scope="col">Veículo</th>
                                <th scope="col">Motorista</th>
                                <th scope="col">Rota</th>
                                <th scope="col">Data</th>
                                <th scope="col">Distância</th>
                                <th scope="col">Estado</th>
                            </tr>
                        </thead>
                        <tbody id="ini-linhas">
                            <?php foreach ($viagens as $v) {
                                $estado = $v->getEstado();
                                $nomeEstado = $estados[$estado][0] ?? $estado;
                                $classeEstado = $estados[$estado][1] ?? 'realizar';
                                $temKm = $v->getKmInicial() !== null && $v->getKmInicial() !== ''
                                && $v->getKmFinal() !== null && $v->getKmFinal() !== '';
                                $distancia = $temKm ? numeroPt($v->getKmFinal() - $v->getKmInicial()) . ' km' : '—';
                                $texto = mb_strtolower($v->getMatricula() . ' ' . $v->getNomeMotorista(), 'UTF-8');
                            ?>
                            <tr data-texto="<?= e($texto) ?>" data-estado="<?= e($estado) ?>" data-veiculo="<?= e($v->getMatricula()) ?>">
                                <td><strong><?= e($v->getMatricula()) ?></strong></td>
                                <td><?= e($v->getNomeMotorista()) ?></td>
                                <td><?= e($v->getOrigem()) ?> - <?= e($v->getDestino()) ?></td>
                                <td><?= e(dataPt($v->getDataInicio())) ?></td>
                                <td><?= e($distancia) ?></td>
                                <td><span class="ini__estado ini__estado--<?= $classeEstado ?>"><?= e($nomeEstado) ?></span></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <p class="ini__vazio" id="ini-vazio" <?= count($viagens) > 0 ? 'hidden' : '' ?>>Nenhuma viagem encontrada.</p>
                </div>
            </section>
        </main>
    </div>
    <script src="../js/sessao.js"></script>
    <script src="../js/inicio.js"></script>
</body>

</html>