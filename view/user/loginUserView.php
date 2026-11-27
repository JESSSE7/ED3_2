<section id="usuarios" class="py-5">
    <div class="container">
        <div class="text-center mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Iniciar sesion</h2>
            <p>Ingresa tu correo y contrasena para acceder a Harmonia</p>
            <p class="text-error">
                <?php foreach ($errors as $error) { ?>
            <h5 style="color: #F54927;"><?= $error ?></h5>
            <?php } ?>
            </p>
            <form method="post" action="./login">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Correo electronico" value="<?= htmlspecialchars($email) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Contrasena" value="<?= htmlspecialchars($password) ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn-solid theme-accent" value="Entrar">
                    </div>
                    <div class="col-md-2">
                        <a href="../" class="btn-solid theme-accent">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
