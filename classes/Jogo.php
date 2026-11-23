<?php
/**
 * Classe: Jogo
 * Responsável: [NOME DO INTEGRANTE 1] (RA: [RA DO INTEGRANTE 1])
 * Descrição: classe abstrata com informações e contrato de pontuação de todo jogo.
 */
declare(strict_types=1);

abstract class Jogo
{
    protected string $nome;
    protected string $identificador;

    protected function __construct(string $nome, string $identificador)
    {
        $this->nome = $nome;
        $this->identificador = $identificador;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getIdentificador(): string
    {
        return $this->identificador;
    }

    /** Cada subclasse define uma maneira própria de calcular os pontos. */
    abstract public function calcularPontuacao(array $estatisticas): int;

    /** Evita números negativos, textos ou valores absurdamente grandes. */
    protected function validarContagem(array $estatisticas, string $campo): int
    {
        $valor = $estatisticas[$campo] ?? null;
        if (!is_int($valor) || $valor < 0 || $valor > 100000) {
            throw new PontuacaoInvalidaException(
                'A estatística "' . $campo . '" deve ser um número inteiro entre 0 e 100000.'
            );
        }

        return $valor;
    }
}
