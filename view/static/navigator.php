<nav class="navbar navbar-expand-lg navbar-harmonia sticky-top shadow-sm" aria-label="Navegación principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">Harmonia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/">
                        <i class="fa-solid fa-house me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/metricas">
                        <i class="fa-solid fa-compact-disc me-1"></i> Catálogo
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/noticias">
                        <i class="fa-solid fa-microphone me-1"></i> Artistas
                    </a>
                </li>
                <?php if (!empty($_SESSION["login"])) { ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/artist/main">
                        <i class="fa-solid fa-pen me-1"></i> Admin artistas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/album/main">
                        <i class="fa-solid fa-record-vinyl me-1"></i> Álbumes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/song/main">
                        <i class="fa-solid fa-music me-1"></i> Canciones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/user/main">
                        <i class="fa-solid fa-users me-1"></i> Usuarios
                    </a>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>