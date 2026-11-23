<?php
/**
 * Classe: JogoCobrinha
 * Responsável: [NOME DO INTEGRANTE 2] (RA: [RA DO INTEGRANTE 2])
 * Descrição: especializa Jogo com pontuação por alimentos coletados.
 */
declare(strict_types=1);

class JogoCobrinha extends Jogo
{
    private const PONTOS_POR_ALIMENTO = 10;

    public function __construct()
    {
        parent::__construct('Cobrinha', 'cobrinha');
    }

    public function calcularPontuacao(array $estatisticas): int
    {
        $alimentos = $this->validarContagem($estatisticas, 'alimentos');
        return $alimentos * self::PONTOS_POR_ALIMENTO;
    }
}
