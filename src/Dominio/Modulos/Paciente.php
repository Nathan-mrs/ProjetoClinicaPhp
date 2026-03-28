<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;
use InvalidArgumentException;

class Paciente {

    function __construct(
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {
        $this->validarCpf($cpf);
    }

    private function validarCpf(string $cpf): void
    {
        $cpfLimpo = preg_replace('/\D/', '', $cpf);
        if (strlen($cpfLimpo) !== 11) {
            throw new InvalidArgumentException("CPF inválido: O CPF deve conter exatamente 11 dígitos numéricos.");
        }
        $this->cpf = $cpfLimpo; // Salva o CPF limpo (apenas números)
    }

    public function recuperarCpf(): string
    {
        return $this->cpf;
    }

    public function recuperarNome(): string
    {
        return $this->nome;
    }

    public function recuperarTelefones(): array
    {
        return $this->telefone;
    }

    public function recuperarDataNascimento(): DateTimeImmutable
    {
        return $this->dataNascimento;
    }

}