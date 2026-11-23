<?php
/**
 * Classe: Fliperama
 * Responsável: [NOME DO INTEGRANTE 3] (RA: [RA DO INTEGRANTE 3])
 * Descrição: disponibiliza os jogos, usa polimorfismo e registra as partidas no banco.
 */
declare(strict_types=1);

class Fliperama
{
    private PDO $conexao;

    /** @var array<string, Jogo> */
    private array $jogos = [];

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
        $this->adicionarJogo(new JogoCobrinha());
        $this->adicionarJogo(new JogoNave());
        $this->adicionarJogo(new JogoTetris());
    }

    private function adicionarJogo(Jogo $jogo): void
    {
        $this->jogos[$jogo->getIdentificador()] = $jogo;
    }

    /** @return Jogo[] */
    public function listarJogos(): array
    {
        return array_values($this->jogos);
    }

    public function obterJogo(string $identificador): Jogo
    {
        if (!isset($this->jogos[$identificador])) {
            throw new InvalidArgumentException('Este jogo não existe no fliperama.');
        }
        return $this->jogos[$identificador];
    }

    /**
     * POLIMORFISMO REAL: a chamada é feita ao tipo-base Jogo; o PHP executa
     * calcularPontuacao() de Cobrinha, Nave ou Tetris conforme o objeto recebido.
     */
    public function calcularPontos(Jogo $jogo, array $estatisticas): int
    {
        return $jogo->calcularPontuacao($estatisticas);
    }

    public function finalizarPartida(Jogador $jogador, Jogo $jogo, array $estatisticas): int
    {
        $idJogador = $jogador->getId();
        if ($idJogador === null) {
            throw new InvalidArgumentException('O jogador precisa estar identificado.');
        }

        $pontos = $this->calcularPontos($jogo, $estatisticas);
        if ($pontos < 0 || $pontos > 100000000) {
            throw new PontuacaoInvalidaException('Pontuação fora do limite permitido.');
        }

        $consulta = $this->conexao->prepare(
            'INSERT INTO partidas (jogador_id, jogo, pontuacao) VALUES (:jogador, :jogo, :pontos)'
        );
        $consulta->execute([
            ':jogador' => $idJogador,
            ':jogo' => $jogo->getIdentificador(),
            ':pontos' => $pontos,
        ]);

        return $pontos;
    }
}
