<?php

$caminhoBanco = __DIR__ . "/banco.sqlite";
$pdo = new PDO("sqlite:$caminhoBanco");

$pdo->exec("
    DROP TABLE IF EXISTS medicos;
    DROP TABLE IF EXISTS pacientes;

    CREATE TABLE medicos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        crm TEXT NOT NULL,
        nome TEXT NOT NULL,
        especialidade TEXT NOT NULL
    );

    CREATE TABLE pacientes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        cpf VARCHAR(11) NOT NULL UNIQUE,
        nome VARCHAR(160) NOT NULL,
        telefone VARCHAR(11) NULL,
        data_nascimento TIMESTAMP,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
");