<?php
/**
 * Classe: JogoNave
 * Responsável: [NOME DO INTEGRANTE 2] (RA: [RA DO INTEGRANTE 2])
 * Descrição: especializa Jogo com pontuação por inimigos destruídos.
 */
declare(strict_types=1);

class JogoNave extends Jogo
{
    private const PONTOS_POR_INIMIGO = 20;

    public function __construct()
    {
        parent::__construct('Nave Espacial', 'nave');
    }

    public function calcularPontuacao(array $estatisticas): int
    {
        $inimigos = $this->validarContagem($estatisticas, 'inimigos');
        return $inimigos * self::PONTOS_POR_INIMIGO;
    }
}
