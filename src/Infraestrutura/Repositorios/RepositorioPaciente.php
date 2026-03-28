<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use DateTimeImmutable;
use PDO;
use PDOException;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        try {
            $sqlQuery = "SELECT * FROM pacientes;";
            $stmt = $this->conexao->query($sqlQuery);

            return $this->hidratacao($stmt);
        } catch (PDOException $e) {
            echo "Erro ao listar pacientes: " . $e->getMessage() . "\n";
            return [];
        }
    }

    public function inserir(Paciente $paciente): bool
    {
        try {
            $inserirQuery = "INSERT INTO pacientes (
                cpf, 
                nome, 
                telefone,
                data_nascimento
            ) VALUES (
                :cpf, 
                :nome, 
                :telefone,
                :data_nascimento
            );";
            
            $stmt = $this->conexao->prepare($inserirQuery);

            $telefones = $paciente->recuperarTelefones();
            $telefonePrincipal = !empty($telefones) ? $telefones[0]->recuperarNumero() : null;

            return $stmt->execute([
                ':cpf' => $paciente->recuperarCpf(),
                ':nome' => $paciente->recuperarNome(),
                ':telefone' => $telefonePrincipal,
                ':data_nascimento' => $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s')
            ]);
        } catch (PDOException $e) {
            echo "Erro ao inserir paciente: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function deletar(Paciente $paciente): bool
    {
        try {
            $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE cpf = ?;");
            $stmt->bindValue(1, $paciente->recuperarCpf(), PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao deletar paciente: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    public function atualizar(Paciente $paciente): bool
    {
        try {
            $atualizarQuery = "UPDATE pacientes 
                                SET 
                                    nome = :nome, 
                                    telefone = :telefone,
                                    data_nascimento = :data_nascimento
                                WHERE 
                                    cpf = :cpf;";
            $stmt = $this->conexao->prepare($atualizarQuery);
            
            $telefones = $paciente->recuperarTelefones();
            $telefonePrincipal = !empty($telefones) ? $telefones[0]->recuperarNumero() : null;

            $stmt->bindValue(':nome', $paciente->recuperarNome());
            $stmt->bindValue(':telefone', $telefonePrincipal);
            $stmt->bindValue(':data_nascimento', $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s'));
            $stmt->bindValue(':cpf', $paciente->recuperarCpf(), PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erro ao atualizar paciente: " . $e->getMessage() . "\n";
            return false;
        }
    }

    public function recuperar(Paciente $paciente): bool
    {
        try {
            $stmt = $this->conexao->prepare("SELECT 1 FROM pacientes WHERE cpf = :cpf LIMIT 1");
            $stmt->execute([':cpf' => $paciente->recuperarCpf()]);
            return $stmt->fetchColumn() !== false;
        } catch (PDOException $e) {
            echo "Erro ao recuperar paciente: " . $e->getMessage() . "\n";
            return false;
        }
    }

    private function hidratacao(PDOStatement $stmt): array
    {
        $listaDadosPacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $listaPacientes = [];

        foreach($listaDadosPacientes as $pac) {
            $telefoneArr = [];
            if (!empty($pac['telefone'])) {
                try {
                    $telefoneArr[] = new Telefone($pac['telefone']);
                } catch (\Exception $e) {
                    // Ignorar falhas de parsing de telefones legados no banco
                }
            }

            $listaPacientes[] = new Paciente(
                $pac['cpf'],
                $pac['nome'],
                $telefoneArr,
                new DateTimeImmutable($pac['data_nascimento'])
            );
        }

        return $listaPacientes;
    }
}
