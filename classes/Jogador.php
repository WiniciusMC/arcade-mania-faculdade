<?php
/**
 * Classe: Jogador
 * Responsável: [NOME DO INTEGRANTE 3] (RA: [RA DO INTEGRANTE 3])
 * Descrição: mantém nome e identificação do participante, com validação e encapsulamento.
 */
declare(strict_types=1);

class Jogador
{
    private ?int $id = null;
    private string $nome;

    public function __construct(string $nome, ?int $id = null)
    {
        $this->setNome($nome);
        if ($id !== null) {
            $this->setId($id);
        }
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $nome = trim(preg_replace('/\s+/u', ' ', $nome) ?? $nome);
        if (strlen($nome) < 2 || strlen($nome) > 50 || preg_match('/[<>\x00-\x1F\x7F]/u', $nome)) {
            throw new InvalidArgumentException('Informe um nome de 2 a 50 caracteres, sem símbolos < ou >.');
        }
        $this->nome = $nome;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identificador de jogador inválido.');
        }
        $this->id = $id;
    }
}
