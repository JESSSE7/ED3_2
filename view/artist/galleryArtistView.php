<section class="container my-5">
    <div class="row mb-4">
        <h2 class="display-5">Artistas</h2>
        <p class="text-justify">Directorio publico de interpretes del catalogo Harmonia.</p>
    </div>
    <?php foreach ($errors as $error) { ?>
    <h5 style="color: #F54927;"><?= htmlspecialchars($error) ?></h5>
    <?php } ?>
    <div class="row g-3">
        <?php
        $temas = ["mielita", "pompon", "fresita", "chuchin", "migajon", "bimbi", "jortoncito", "chispin"];
        foreach ($listArtist as $artista) {
            $tema = $temas[($artista->getId() - 1) % count($temas)];
            $img = "imagen" . ((($artista->getId() - 1) % 10) + 1) . ".jpg";
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 <?= $tema ?>">
            <article class="card h-100">
                <img src="<?= $base ?>/resources/<?= $img ?>" class="card-img-top"
                    alt="<?= htmlspecialchars($artista->getName()) ?>">
                <div class="card-body text-center">
                    <h3 class="card-title cancion-color"><?= htmlspecialchars($artista->getName()) ?></h3>
                    <p class="card-text"><?= htmlspecialchars($artista->getCountry()) ?> · <?= $artista->getDebutYear() ?></p>
                    <p class="card-text small"><?= htmlspecialchars($artista->getBio()) ?></p>
                </div>
            </article>
        </div>
        <?php } ?>
    </div>
</section>
