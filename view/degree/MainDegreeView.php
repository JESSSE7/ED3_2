<section id="oferta" class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Generos musicales</h2>
            <p>Administra los generos del catalogo Harmonia</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-carreras" class="form-control"
                        placeholder="Filtrar genero (ej. Pop)...">
                </div>
                <div class="col-md-3">
                    <a href="./new" class="btn-solid theme-accent mt-2">Agregar genero</a>
                </div>
                <div class="col-md-12">
                    <p class="text-error">
                        <?php foreach ($errors as $error) { ?>
                    <h5 style="color: #F54927;"><?= $error ?></h5><?php } ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach ($listDegree as $degree) { ?>
            <div class="col-md-4 carrera-card" data-nombre="<?= $degree->getName() ?>">
                <div class="card h-100 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="icon-circle mx-auto mb-2 d-flex align-items-center justify-content-center">
                            <i class="fa-solid fa-music fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($degree->getName()) ?></h3>
                        <p class="text-muted small"><?= htmlspecialchars($degree->getDescription()) ?></p>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <button class="btn btn-outline-primary btn-sm btn-carrera-info"
                                data-carrera="<?= htmlspecialchars($degree->getName()) ?>">Ver</button>
                            <form method="post" action="./edit" class="m-0">
                                <input type="hidden" name="id" value="<?= $degree->getId() ?>" required>
                                <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                            </form>
                            <form method="post" action="./delete" class="m-0">
                                <input type="hidden" name="id" value="<?= $degree->getId() ?>" required>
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
