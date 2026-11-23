-- Arcade Mania: execute este arquivo pela aba SQL do phpMyAdmin.
CREATE DATABASE IF NOT EXISTS arcade_mania
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE arcade_mania;

CREATE TABLE IF NOT EXISTS jogadores (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_jogadores_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS partidas (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    jogador_id INT UNSIGNED NOT NULL,
    jogo VARCHAR(20) NOT NULL,
    pontuacao INT UNSIGNED NOT NULL,
    data_hora TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_ranking (jogo, pontuacao),
    KEY idx_jogador_historico (jogador_id, data_hora),
    CONSTRAINT fk_partida_jogador FOREIGN KEY (jogador_id)
        REFERENCES jogadores (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
