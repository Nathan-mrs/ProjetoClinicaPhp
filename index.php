<?php

use Luizlins\Projeto01\Modulos\Medico;
use Luizlins\Projeto01\Modulos\Paciente;
use Luizlins\Projeto01\Modulos\Consulta;
use Luizlins\Projeto01\Configuracoes\Telefone;

require_once "./vendor/autoload.php"; 

$medico = new Medico(
    null,
    "CRM/PI 24546",
    "Nathan Almeida",
    "Oftomologista"
);

$telefone = new Telefone("98970002287");

$dataNascimento = new DateTimeImmutable("2007-05-29");
$paciente = new Paciente(
    "006 237 863 54",
    "Maria Antonia",
    [$telefone, $telefone, $telefone, $telefone],
    $dataNascimento
);

$dataConsulta = new DateTimeImmutable("2026-03-01 13:00"); 
$consulta = new Consulta(
    $medico,
    $paciente,
    $dataConsulta,
    400.00
);

var_dump($consulta);