<?php

require_once "vendor/autoload.php";

use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

$repoMedico = new RepositorioMedico();
$repoPaciente = new RepositorioPaciente();

echo "====================================\n";
echo "👨‍⚕️  MÉDICOS NO BANCO DE DADOS       \n";
echo "====================================\n";
$medicos = $repoMedico->listar();
if (empty($medicos)) {
    echo "Nenhum médico encontrado.\n";
} else {
    foreach ($medicos as $med) {
        echo "ID: " . $med->recuperarId() . " | Nome: " . $med->recuperarNome() . " | CRM: " . $med->recuperarCRM() . " | Especialidade: " . $med->recuperarEspecialidade() . "\n";
    }
}

echo "\n";
echo "====================================\n";
echo "🤕  PACIENTES NO BANCO DE DADOS     \n";
echo "====================================\n";
$pacientes = $repoPaciente->listar();
if (empty($pacientes)) {
    echo "Nenhum paciente encontrado.\n";
} else {
    foreach ($pacientes as $pac) {
        $tel = !empty($pac->recuperarTelefones()) ? $pac->recuperarTelefones()[0]->recuperarNumero() : 'N/A';
        $nascimento = $pac->recuperarDataNascimento()->format('d/m/Y');
        
        echo "CPF: " . $pac->recuperarCpf() . " | Nome: " . $pac->recuperarNome() . " | Tel: " . $tel . " | Nascimento: " . $nascimento . "\n";
    }
}
echo "====================================\n";
