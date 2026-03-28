<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioMedicoInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use PDO;
use PDOException;
use PDOStatement;

class RepositorioMedico implements RepositorioMedicoInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        try {
            $sqlQuery = "SELECT * FROM medicos;";
            $stmt = $this->conexao->query($sqlQuery);

            return $this->hidratacao($stmt);
        } catch (PDOException $e) {
            echo "Erro ao listar médicos: " . $e->getMessage() . "\n";
            return [];
        }
    }

    public function inserir(Medico $medico): bool
    {
        try {
            $inserirQuery = "INSERT INTO medicos (
                crm, 
                nome, 
                especialidade
            ) VALUES (
                :crm, 
                :nome, 
                :especialidade
            );";
            $stmt = $this->conexao->prepare($inserirQuery);

            $sucesso = $stmt->execute([
                ':crm' => $medico->recuperarCRM(),
                ':nome' => $medico->recuperarNome(),
                ':especialidade' => $medico->recuperarEspecialidade(),
            ]);

            $medico->definirId($this->conexao->lastInsertId());

            return $sucesso;
        } catch (PDOException $e) {
            echo "Erro ao inserir médico: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function deletar(Medico $medico): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM medicos WHERE id = ?;");
            $stmt->bindValue(1, $medico->recuperarId(), PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao deletar médico: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    public function atualizar(Medico $medico): bool
    {
        try {
            $atualizarQuery = "UPDATE medicos 
                                SET 
                                    crm = :crm, 
                                    nome = :nome, 
                                    especialidade = :especialidade 
                                WHERE 
                                    id = :id;";
            $stmt = $this->conexao->prepare($atualizarQuery);
            $stmt->bindValue(':crm', $medico->recuperarCRM());
            $stmt->bindValue(':nome', $medico->recuperarNome());
            $stmt->bindValue(':especialidade', $medico->recuperarEspecialidade());
            $stmt->bindValue(':id', $medico->recuperarId(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao atualizar médico: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function recuperar(Medico $medico): bool
    {
        try {
            $stmt = $this->conexao->prepare("SELECT 1 FROM medicos WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $medico->recuperarId()]);
            return $stmt->fetchColumn() !== false;
        } catch (PDOException $e) {
            echo "Erro ao recuperar médico: " . $e->getMessage() . "\n";
            return false;
        }
    }

    private function hidratacao(PDOStatement $stmt): array
    {
        $listaDadosMedicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaMedicos = [];

        foreach($listaDadosMedicos as $medico) {
            $listaMedicos[] = new Medico(
                $medico['id'],
                $medico['crm'],
                $medico['nome'],
                $medico['especialidade'],
            );
        }

        return $listaMedicos;
    }
}
