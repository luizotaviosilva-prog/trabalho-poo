<?php
$musicas = [
    ["titulo" => "Blinding Lights", "artista" => "The Weeknd"],
    ["titulo" => "Shape of You", "artista" => "Ed Sheeran"],
    ["titulo" => "Levitating", "artista" => "Dua Lipa"]
];

$podcasts = [
    ["titulo" => "Flow Podcast", "host" => "Igor Coelho"],
    ["titulo" => "Podpah", "host" => "Igão e Mítico"],
    ["titulo" => "Inteligência Ltda", "host" => "Rogério Vilela"]
];

$videos = [
    ["titulo" => "Como Programar em PHP"],
    ["titulo" => "Curso de POO Completo"],
    ["titulo" => "Criando um App de Streaming"]
];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AppStreaming+</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#121212;
    color:white;
}

header{
    background:#1DB954;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    margin:auto;
    padding:20px;
}

.section{
    margin-bottom:40px;
}

.section h2{
    margin-bottom:15px;
}

.cards{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.card{
    background:#1e1e1e;
    padding:15px;
    border-radius:10px;
    width:250px;
    transition:0.3s;
}

.card:hover{
    transform:scale(1.05);
}

footer{
    text-align:center;
    padding:20px;
    background:#1e1e1e;
}
</style>

</head>
<body>

<header>
    <h1>🎵 AppStreaming+</h1>
    <p>Músicas, Podcasts e Vídeos</p>
</header>

<div class="container">

    <div class="section">
        <h2>🎶 Músicas</h2>

        <div class="cards">
            <?php foreach($musicas as $musica){ ?>
                <div class="card">
                    <h3><?= $musica["titulo"] ?></h3>
                    <p><?= $musica["artista"] ?></p>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="section">
        <h2>🎙 Podcasts</h2>

        <div class="cards">
            <?php foreach($podcasts as $podcast){ ?>
                <div class="card">
                    <h3><?= $podcast["titulo"] ?></h3>
                    <p><?= $podcast["host"] ?></p>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="section">
        <h2>🎥 Vídeos Curtos</h2>

        <div class="cards">
            <?php foreach($videos as $video){ ?>
                <div class="card">
                    <h3><?= $video["titulo"] ?></h3>
                    <button style="margin-top:10px;padding:8px 15px;border:none;border-radius:5px;background:#1DB954;color:white;cursor:pointer;">
                        Assistir
                    </button>
                </div>
            <?php } ?>
        </div>
    </div>

</div>

<footer>
    <p>© 2026 AppStreaming+ - Projeto PHP</p>
</footer>

</body>
</html>
