<section class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2"><?= htmlspecialchars($titleDlg) ?></h2>
            <?php foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= htmlspecialchars($error) ?></h5>
            <?php } ?>
            <form method="post" action="./new">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" name="id" value="<?= $objAlbum->getId() ?>" required>
                        <select name="artist_id" class="form-control" required>
                            <option value="0">Selecciona un artista</option>
                            <?php foreach ($listArtist as $artist) { ?>
                            <option value="<?= $artist->getId() ?>" <?= $objAlbum->getArtistId() === $artist->getId() ? "selected" : "" ?>>
                                <?= htmlspecialchars($artist->getName()) ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" name="title" class="form-control" placeholder="Titulo"
                            value="<?= htmlspecialchars($objAlbum->getTitle()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" name="release_year" class="form-control" placeholder="Anio"
                            value="<?= $objAlbum->getReleaseYear() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" name="genre" class="form-control" placeholder="Genero"
                            value="<?= htmlspecialchars($objAlbum->getGenre()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn-solid theme-accent" value="Guardar">
                    </div>
                    <div class="col-md-2">
                        <a href="./main" class="btn-solid theme-accent">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
