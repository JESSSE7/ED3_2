<?php
class FrontController
{
    private $prefix;

    public function __construct()
    {
        $scriptName = str_replace('\\', '/', $_SERVER["SCRIPT_NAME"] ?? '/index.php');
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        $this->prefix = ($basePath === '' || $basePath === '.')
            ? ''
            : $basePath;
    }

    private function requireAuth(): void
    {
        if (!empty($_SESSION["login"])) {
            return;
        }

        SimpleLogger::getInstance()->info(
            "Acceso bloqueado por falta de sesion",
            ["uri" => $_SERVER["REQUEST_URI"] ?? ""]
        );

        $url = $this->prefix . "/user/login";

        if (!headers_sent()) {
            header("Location: " . $url);
        } else {
            echo "<script>window.location.href=" . json_encode($url) . ";</script>";
        }

        exit;
    }

    public function getRoute()
    {
        // Variable disponible para las vistas incluidas desde este método.
        $base = $this->prefix;

        $uri = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
        $route = is_string($uri) ? $uri : "/";

        // Eliminar el prefijo del proyecto.
        if (
            $this->prefix !== '' &&
            ($route === $this->prefix ||
            strpos($route, $this->prefix . '/') === 0)
        ) {
            $route = substr($route, strlen($this->prefix));
        }

        $route = '/' . ltrim($route, '/');

        if ($route === '//') {
            $route = '/';
        }

        switch ($route) {

            case "/":
            case "/admisiones":
                require_once("./view/admisiones.php");
                break;

            case "/metricas":
                require_once("./view/metricas.php");
                break;

            case "/noticias":
                ControllerArtist::getInstance()->gallery();
                break;

            case "/artist/main":
                $this->requireAuth();
                ControllerArtist::getInstance()->main();
                break;

            case "/artist/new":
                $this->requireAuth();
                ControllerArtist::getInstance()->new();
                break;

            case "/artist/edit":
                $this->requireAuth();
                ControllerArtist::getInstance()->edit();
                break;

            case "/artist/delete":
                $this->requireAuth();
                ControllerArtist::getInstance()->delete();
                break;

            case "/album/main":
                $this->requireAuth();
                ControllerAlbum::getInstance()->main();
                break;

            case "/album/new":
                $this->requireAuth();
                ControllerAlbum::getInstance()->new();
                break;

            case "/album/edit":
                $this->requireAuth();
                ControllerAlbum::getInstance()->edit();
                break;

            case "/album/delete":
                $this->requireAuth();
                ControllerAlbum::getInstance()->delete();
                break;

            case "/song/main":
                $this->requireAuth();
                ControllerSong::getInstance()->main();
                break;

            case "/song/new":
                $this->requireAuth();
                ControllerSong::getInstance()->new();
                break;

            case "/song/edit":
                $this->requireAuth();
                ControllerSong::getInstance()->edit();
                break;

            case "/song/delete":
                $this->requireAuth();
                ControllerSong::getInstance()->delete();
                break;

            case "/ofertaAcademica/main":
                $this->requireAuth();
                ControllerDegree::getInstance()->main();
                break;

            case "/ofertaAcademica/new":
                $this->requireAuth();
                ControllerDegree::getInstance()->new();
                break;

            case "/ofertaAcademica/edit":
                $this->requireAuth();
                ControllerDegree::getInstance()->edit();
                break;

            case "/ofertaAcademica/delete":
                $this->requireAuth();
                ControllerDegree::getInstance()->delete();
                break;

            case "/user/main":
                $this->requireAuth();
                ControllerUser::getInstance()->main();
                break;

            case "/user/new":
                ControllerUser::getInstance()->new();
                break;

            case "/user/edit":
                $this->requireAuth();
                ControllerUser::getInstance()->edit();
                break;

            case "/user/delete":
                $this->requireAuth();
                ControllerUser::getInstance()->delete();
                break;

            case "/user/login":
                ControllerUser::getInstance()->login();
                break;

            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;

            default:
                require_once("./view/admisiones.php");
                break;
        }
    }
}