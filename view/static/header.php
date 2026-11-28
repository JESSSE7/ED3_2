<header class="harmonia-header py-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $base ?>/resources/imagen1.jpg" alt="Harmonia"
                class="logo-img rounded-circle" />
            <div>
                <h1 class="h4 mb-0 fw-bold">Harmonia</h1>
                <p class="mb-0 small header-sub">UPEMOR · ITIID · Aplicaciones Web</p>
            </div>
        </div>
        <nav aria-label="Acceso de usuarios">
            <ul class="nav">
                <?php if (empty($_SESSION["login"])) { ?>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/login" class="nav-link px-2">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesión
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/new" class="nav-link px-2">
                        <i class="fa-solid fa-user-plus me-1"></i> Registro
                    </a>
                </li>
                <?php } else {
                    $username = $_SESSION["userName"] ?? "Usuario";
                ?>
                <li class="nav-item">
                    <span class="nav-link px-2">
                        <i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($username) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="<?= $base ?>/user/logout" class="nav-link px-2">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Cerrar sesión
                    </a>
                </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>