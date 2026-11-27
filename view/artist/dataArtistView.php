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
                        <input type="hidden" name="id" value="<?= $objArtist->getId() ?>" required>
                        <input type="text" name="name" class="form-control" placeholder="Nombre"
                            value="<?= htmlspecialchars($objArtist->getName()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" name="country" class="form-control" placeholder="Pais"
                            value="<?= htmlspecialchars($objArtist->getCountry()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="number" name="debut_year" class="form-control" placeholder="Anio de debut"
                            value="<?= $objArtist->getDebutYear() ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" name="bio" class="form-control" placeholder="Biografia"
                            value="<?= htmlspecialchars($objArtist->getBio()) ?>" required>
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
