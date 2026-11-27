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
                        <input type="hidden" name="id" value="<?= $objSong->getId() ?>" required>
                        <select name="album_id" class="form-control" required>
                            <option value="0">Selecciona un album</option>
                            <?php foreach ($listAlbum as $album) { ?>
                            <option value="<?= $album->getId() ?>" <?= $objSong->getAlbumId() === $album->getId() ? "selected" : "" ?>>
                                <?= htmlspecialchars($album->getTitle()) ?>
                            </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" name="title" class="form-control" placeholder="Titulo"
                            value="<?= htmlspecialchars($objSong->getTitle()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" name="duration_sec" class="form-control" placeholder="Duracion en segundos"
                            value="<?= $objSong->getDurationSec() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" name="track_number" class="form-control" placeholder="Numero de pista"
                            value="<?= $objSong->getTrackNumber() ?>" required>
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
