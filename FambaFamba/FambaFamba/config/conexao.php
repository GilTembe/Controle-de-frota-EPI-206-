<?php
mysqli_report(MYSQLI_REPORT_OFF);
date_default_timezone_set('Africa/Maputo');
$conexao = mysqli_connect("localhost", "root", "", "famba", "3307");
if (!$conexao) {
    die('Erro ao ligar à base de dados');
}
mysqli_set_charset($conexao, 'utf8mb4');
mysqli_query($conexao, "SET time_zone = '+02:00'");

function esc($texto)
{
    global $conexao;
    return mysqli_real_escape_string($conexao, (string) $texto);
}
