<section class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Administrar albumes</h2>
            <p>CRUD de albumes. Esta seccion requiere sesion iniciada.</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-3">
                    <a href="./new" class="btn-solid theme-accent">Agregar album</a>
                </div>
                <div class="col-md-12">
                    <?php foreach ($errors as $error) { ?>
                    <h5 style="color: #F54927;"><?= htmlspecialchars($error) ?></h5>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($listAlbum as $album) { ?>
            <div class="col-md-4">
                <div class="card h-100 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle mx-auto mb-2 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-compact-disc fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($album->getTitle()) ?></h3>
                        <p class="small"><?= htmlspecialchars($artistNames[$album->getArtistId()] ?? "Artista") ?></p>
                        <p class="small"><?= htmlspecialchars($album->getGenre()) ?> · <?= $album->getReleaseYear() ?></p>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <form method="post" action="./edit" class="m-0">
                                <input type="hidden" name="id" value="<?= $album->getId() ?>" required>
                                <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                            </form>
                            <form method="post" action="./delete" class="m-0">
                                <input type="hidden" name="id" value="<?= $album->getId() ?>" required>
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
