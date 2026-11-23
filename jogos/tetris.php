<?php
$slug = 'tetris';
$titulo = 'Tetris';
$subtitulo = 'BLOCK PUZZLE';
$descricao = 'Organize as peças que caem e elimine linhas para acumular pontos.';
$tema = 'azul';
$largura = 300;
$altura = 600;
$primeiroRotulo = 'LINHAS';
$segundoRotulo = 'PONTOS';
$instrucoes = ['← → para mover; ↑ para girar.', '↓ para acelerar; ESPAÇO para queda instantânea.', 'Quanto mais linhas simultâneas, mais pontos.'];
$controles = [['left','←'], ['rotate','↻'], ['right','→'], ['down','↓'], ['drop','⤓']];
require __DIR__ . '/_estrutura.php';
