<?php

require_once "vendor/autoload.php";

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

echo "Iniciando a inserção de dados fictícios no banco de dados...\n\n";

// Criar Repositórios
$repositorioMedico = new RepositorioMedico();
$repositorioPaciente = new RepositorioPaciente();

// 1. Criar e inserir Médicos
$medico1 = new Medico(null, "CRM/SP 12345", "Dr. Gregory House", "Diagnóstico");
$medico2 = new Medico(null, "CRM/RJ 54321", "Dra. Meredith Grey", "Cirurgia Geral");

$repositorioMedico->inserir($medico1);
echo "Médico(a) '{$medico1->recuperarNome()}' inserido com sucesso!\n";

$repositorioMedico->inserir($medico2);
echo "Médico(a) '{$medico2->recuperarNome()}' inserido com sucesso!\n";

// 2. Criar e inserir Pacientes
$paciente1 = new Paciente(
    "12345678909", 
    "João da Silva", 
    [new Telefone("11999998888")], 
    new DateTimeImmutable("1985-04-12")
);

$paciente2 = new Paciente(
    "98765432100", 
    "Maria Aparecida", 
    [new Telefone("21988887777")], 
    new DateTimeImmutable("1992-11-23")
);

$repositorioPaciente->inserir($paciente1);
echo "Paciente '{$paciente1->recuperarNome()}' inserido com sucesso!\n";

$repositorioPaciente->inserir($paciente2);
echo "Paciente '{$paciente2->recuperarNome()}' inserido com sucesso!\n";

echo "\nPopulação concluída com sucesso!\n";
