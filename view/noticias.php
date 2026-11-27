<section class="container my-5">
    <div class="row mb-4">
        <h2 class="display-5">Artistas</h2>
        <p class="text-justify">Directorio publico de interpretes del catalogo Harmonia.</p>
    </div>
    <div class="row g-3">
        <?php
        $artistas = [
            ["nombre" => "Mandarinas", "pais" => "Mexico", "img" => "imagen3.jpg", "tema" => "mielita"],
            ["nombre" => "Travis Scott", "pais" => "Estados Unidos", "img" => "imagen10.jpg", "tema" => "pompon"],
            ["nombre" => "Kenia OS", "pais" => "Mexico", "img" => "imagen5.jpg", "tema" => "fresita"],
            ["nombre" => "Leon Larregui", "pais" => "Mexico", "img" => "imagen4.jpg", "tema" => "chuchin"],
            ["nombre" => "Kevin Kaarl", "pais" => "Mexico", "img" => "imagen2.jpg", "tema" => "migajon"],
            ["nombre" => "Timbiriche", "pais" => "Mexico", "img" => "imagen6.jpg", "tema" => "bimbi"],
            ["nombre" => "Sabrina Carpenter", "pais" => "Estados Unidos", "img" => "imagen7.jpg", "tema" => "jortoncito"],
            ["nombre" => "A\$AP Rocky", "pais" => "Estados Unidos", "img" => "imagen8.jpg", "tema" => "chispin"],
            ["nombre" => "Billy Idol", "pais" => "Reino Unido", "img" => "imagen9.jpg", "tema" => "mielita"],
            ["nombre" => "Darviin", "pais" => "Mexico", "img" => "imagen20.jpg", "tema" => "pompon"],
        ];
        foreach ($artistas as $artista) {
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 <?= htmlspecialchars($artista["tema"]) ?>">
            <article class="card h-100">
                <img src="<?= $base ?>/resources/<?= htmlspecialchars($artista["img"]) ?>" class="card-img-top"
                    alt="<?= htmlspecialchars($artista["nombre"]) ?>">
                <div class="card-body text-center">
                    <h3 class="card-title cancion-color"><?= htmlspecialchars($artista["nombre"]) ?></h3>
                    <p class="card-text"><?= htmlspecialchars($artista["pais"]) ?></p>
                </div>
            </article>
        </div>
        <?php } ?>
    </div>
</section>
