<?php
$canciones = [
    ["id" => 1, "titulo" => "Mandarinas", "artista" => "Mandarinas", "img" => "imagen3.jpg", "audio" => "Mandarinas.mp3", "tema" => "mielita"],
    ["id" => 2, "titulo" => "MY EYES", "artista" => "Travis Scott", "img" => "imagen10.jpg", "audio" => "Travis Scott - MY EYES (Official Audio).mp3", "tema" => "pompon"],
    ["id" => 3, "titulo" => "Morir de Amor", "artista" => "Kenia OS", "img" => "imagen5.jpg", "audio" => "Kenia OS - Morir de Amor (Letra Lyrics).mp3", "tema" => "fresita"],
    ["id" => 4, "titulo" => "Brillas", "artista" => "Leon Larregui", "img" => "imagen4.jpg", "audio" => "León Larregui - Brillas (Video Oficial).mp3", "tema" => "chuchin"],
    ["id" => 5, "titulo" => "Toda Esta Ciudad", "artista" => "Kevin Kaarl", "img" => "imagen2.jpg", "audio" => "Kevin Kaarl - Toda Esta Ciudad (Lyric Video).mp3", "tema" => "migajon"],
    ["id" => 6, "titulo" => "Con Todos Menos Conmigo", "artista" => "Timbiriche", "img" => "imagen6.jpg", "audio" => "Timbiriche - Con Todos Menos Conmigo (Audio).mp3", "tema" => "bimbi"],
    ["id" => 7, "titulo" => "Espresso", "artista" => "Sabrina Carpenter", "img" => "imagen7.jpg", "audio" => "Sabrina Carpenter - Espresso.mp3", "tema" => "jortoncito"],
    ["id" => 8, "titulo" => "I Smoked Away My Brain", "artista" => "A\$AP Rocky", "img" => "imagen8.jpg", "audio" => "A\$AP Rocky - I Smoked Away My Brain (I'm God x Demons Mashup) (Audio) ft. Imogen Heap, Clams Casino.mp3", "tema" => "chispin"],
    ["id" => 9, "titulo" => "Eyes Without A Face", "artista" => "Billy Idol", "img" => "imagen9.jpg", "audio" => "Billy Idol - Eyes Without A Face.mp3", "tema" => "mielita"],
    ["id" => 10, "titulo" => "Mi dios", "artista" => "Darviin", "img" => "imagen20.jpg", "audio" => "Darviin - Mi dios (Letra).mp3", "tema" => "pompon"],
];
?>
<section class="container my-4">
    <div class="row mb-4">
        <h2 class="display-3">Catalogo Harmonia</h2>
        <p class="text-justify">
            Elige una cancion, dale play y disfruta. Usa pausa o reinicia cuando quieras.
        </p>
    </div>
    <div class="row g-3 justify-content-center">
        <?php foreach ($canciones as $track) {
            $audioSrc = $base . "/resources/audio/" . rawurlencode($track["audio"]);
            $imgSrc = $base . "/resources/" . $track["img"];
            $aid = "audio" . $track["id"];
            $pid = "portada" . $track["id"];
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 <?= htmlspecialchars($track["tema"]) ?>">
            <div class="card h-100">
                <img src="<?= htmlspecialchars($imgSrc) ?>" data-original="<?= htmlspecialchars($imgSrc) ?>"
                    class="card-img-top" alt="<?= htmlspecialchars($track["titulo"]) ?>" id="<?= $pid ?>">
                <div class="card-body text-center">
                    <h3 class="card-title cancion-color"><?= htmlspecialchars($track["titulo"]) ?></h3>
                    <p class="card-text"><?= htmlspecialchars($track["artista"]) ?></p>
                    <audio id="<?= $aid ?>" src="<?= htmlspecialchars($audioSrc) ?>" controls class="w-100 my-3"></audio>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <button type="button" class="btn-solid theme-accent" onclick="reproducir('<?= $aid ?>')">Play</button>
                        <button type="button" class="btn-solid theme-accent" onclick="pausar('<?= $aid ?>')">Pausa</button>
                        <button type="button" class="btn-solid theme-accent" onclick="reiniciar('<?= $aid ?>')">Reiniciar</button>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</section>
