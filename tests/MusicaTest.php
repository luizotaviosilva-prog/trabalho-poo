<?php

require_once __DIR__ . "/../classes/Musica.php";

echo "<h2>Teste Música</h2>";

$musica = new Musica(
    "blind",
    200,
    "korn"
);

$resultado = $musica->reproduzir();

if ($resultado === "Tocando música: blind - Artista: korn") {
    echo "✅ Teste deu certo";
} else {
    echo "❌ Teste falhou";
    echo "<br>Resultado: " . $resultado;
