<?php
/**
 * Classe: JogoTetris
 * Responsável: [NOME DO INTEGRANTE 2] (RA: [RA DO INTEGRANTE 2])
 * Descrição: especializa Jogo com pontos por linhas eliminadas simultaneamente.
 */
declare(strict_types=1);

class JogoTetris extends Jogo
{
    private const PONTOS_SIMPLES = 100;
    private const PONTOS_DUPLAS = 300;
    private const PONTOS_TRIPLAS = 500;
    private const PONTOS_TETRIS = 800;

    public function __construct()
    {
        parent::__construct('Tetris', 'tetris');
    }

    public function calcularPontuacao(array $estatisticas): int
    {
        $simples = $this->validarContagem($estatisticas, 'simples');
        $duplas = $this->validarContagem($estatisticas, 'duplas');
        $triplas = $this->validarContagem($estatisticas, 'triplas');
        $tetris = $this->validarContagem($estatisticas, 'tetris');

        return $simples * self::PONTOS_SIMPLES
            + $duplas * self::PONTOS_DUPLAS
            + $triplas * self::PONTOS_TRIPLAS
            + $tetris * self::PONTOS_TETRIS;
    }
}
