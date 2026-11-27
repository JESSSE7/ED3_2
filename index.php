<?php
ob_start();
session_start();
require_once("./src/loader.php");
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harmonia | Catalogo musical UPEMOR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>/resources/style.css">
</head>

<body>
    <?php include_once("./view/static/header.php") ?>
    <?php include_once("./view/static/navigator.php") ?>
    <main id="inicio">
        <?php
        $frontController->getRoute();
        ?>
    </main>
    <?php include_once("./view/static/footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $base ?>/resources/main.js"></script>
</body>

</html>
