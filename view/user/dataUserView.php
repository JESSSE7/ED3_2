<section id="usuarios" class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2"><?= $titleDlg ?></h2>
            <p>Proporciona los datos del usuario</p>
            <p class="text-error">
                <?php foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= $error ?></h5>
            <?php } ?>
            </p>
            <form method="post" action="./new">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="hidden" id="id" name="id" class="form-control"
                            value="<?= $objUser->getId() ?>" required>
                        <input type="text" id="name" name="name" class="form-control"
                            placeholder="Nombre" value="<?= htmlspecialchars($objUser->getName()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Correo electronico" value="<?= htmlspecialchars($objUser->getEmail()) ?>"
                            required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="text" id="phone" name="phone" class="form-control"
                            placeholder="Telefono" value="<?= htmlspecialchars($objUser->getPhone()) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="<?= $tipoPassword ?? 'password' ?>" id="password" name="password" class="form-control"
                            placeholder="Contrasena" value="<?= htmlspecialchars($objUser->getPassword()) ?>" required>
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
