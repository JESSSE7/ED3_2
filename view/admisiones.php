<section class="hero-musica py-5 text-center">
    <div class="container py-4">
        <span class="badge-harmonia mb-3">Evidencia de desempeno · Unidad 3</span>
        <h2 class="display-4 fw-bold mb-3">Harmonia</h2>
        <p class="lead mx-auto mb-4" style="max-width: 760px;">
            Sistema de gestion musical para administrar artistas, albumes y canciones
            con autenticacion, sesiones y operaciones CRUD sobre un catalogo transaccional.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="<?= $base ?>/metricas" class="btn-solid theme-accent">Ir al catalogo</a>
            <a href="<?= $base ?>/noticias" class="btn-solid theme-accent">Ver artistas</a>
            <a href="<?= $base ?>/album/main" class="btn-solid theme-accent">Albumes (sesion)</a>
            <a href="<?= $base ?>/user/login" class="btn-solid theme-accent">Iniciar sesion</a>
            <a href="https://github.com/JESSSE7/ED2.git" target="_blank" rel="noopener noreferrer"
                class="btn-solid theme-accent">Repositorio GitHub</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <article class="card h-100 p-4">
                    <h3 class="h5 fw-bold">Institucion</h3>
                    <p class="mb-0">Universidad Politecnica del Estado de Morelos (UPEMOR)</p>
                </article>
            </div>
            <div class="col-lg-4">
                <article class="card h-100 p-4">
                    <h3 class="h5 fw-bold">Carrera y asignatura</h3>
                    <p class="mb-1">Ingenieria en Tecnologias de la Informacion e Innovacion Digital (ITIID)</p>
                    <p class="mb-0">Aplicaciones Web · Desarrollo del Back-end</p>
                </article>
            </div>
            <div class="col-lg-4">
                <article class="card h-100 p-4">
                    <h3 class="h5 fw-bold">Docente</h3>
                    <p class="mb-0">Nancy Zuniga E.</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-5 section-cream">
    <div class="container">
        <h2 class="h3 fw-bold text-center mb-4">Equipo de desarrollo</h2>
        <div class="row g-3 justify-content-center">
            <div class="col-md-4">
                <article class="card text-center p-4">
                    <h3 class="h5 mb-1">Integrante 1</h3>
                    <p class="mb-0">Bustamante Ayala Jesus Antonio</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card text-center p-4">
                    <h3 class="h5 mb-1">Integrante 2</h3>
                    <p class="mb-0">Rodriguez Hernadez Mariana</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="card text-center p-4">
                    <h3 class="h5 mb-1">Integrante 3</h3>
                    <p class="mb-0">Pascasio Romero Jessait Emmanuel</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="h3 fw-bold mb-3">Proposito del sistema</h2>
                <p>
                    Harmonia concentra un catalogo musical transaccional: consulta publica de canciones y artistas,
                    administracion de generos y gestion de usuarios autenticados. El objetivo academico es aplicar
                    MVC, Front Controller, PDO con consultas preparadas, Singleton, Logger y control de sesiones.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fa-solid fa-music me-2"></i>Catalogo de canciones con reproductor</li>
                    <li class="mb-2"><i class="fa-solid fa-user-group me-2"></i>Directorio de artistas</li>
                    <li class="mb-2"><i class="fa-solid fa-lock me-2"></i>CRUD de generos y usuarios con sesion</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="<?= $base ?>/resources/imagen2.jpg" alt="Portada musical" class="img-fluid rounded-4 shadow">
            </div>
        </div>
    </div>
</section>
