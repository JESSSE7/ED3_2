<?php
class ControllerArtist extends Controller
{
    private static ?ControllerArtist $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryArtist();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if ($object->getCountry() === "") throw new Exception("Se debe proporcionar un pais");
        if ($object->getDebutYear() < 1900) throw new Exception("Se debe proporcionar un anio de debut valido");
        if ($object->getBio() === "") throw new Exception("Se debe proporcionar una biografia");
        return true;
    }

  public function gallery(): void
{
    $listArtist = [];
    $errors = [];

    // Detectar automáticamente la ruta del proyecto
    $scriptName = str_replace(
        '\\',
        '/',
        $_SERVER["SCRIPT_NAME"] ?? '/index.php'
    );

    $base = rtrim(dirname($scriptName), '/');

    if ($base === '.' || $base === '/') {
        $base = '';
    }

    try {
        $listArtist = $this->getRepository()->getAll();
    } catch (Exception $ex) {
        $errors[] = $ex->getMessage();
    }

    require_once("./view/artist/galleryArtistView.php");
}

    public function main(): void
    {
        $listArtist = [];
        $errors = [];
        try {
            $listArtist = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/MainArtistView.php");
    }

    public function new(): void
    {
        $titleDlg = "Agregar artista";
        $objArtist = new Artist();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $objArtist->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objArtist->setName($_POST["name"]);
                $objArtist->setCountry($_POST["country"]);
                $objArtist->setDebutYear((int) $_POST["debut_year"]);
                $objArtist->setBio($_POST["bio"]);
                $this->save($objArtist);
                SimpleLogger::getInstance()->info("Artista guardado", ["id" => $objArtist->getId(), "name" => $objArtist->getName()]);
                if (!headers_sent()) {
                    header("Location: ./main");
                } else {
                    echo "<script>window.location.href='./main';</script>";
                }
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/dataArtistView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar artista";
        $objArtist = new Artist();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $objArtist = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/artist/dataArtistView.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) {
                $this->repository->delete((int) $_POST["id"]);
                SimpleLogger::getInstance()->info("Artista eliminado", ["id" => $_POST["id"]]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("No se pudo eliminar el artista", ["error" => $ex->getMessage()]);
        }
        if (!headers_sent()) {
            header("Location: ./main");
        } else {
            echo "<script>window.location.href='./main';</script>";
        }
        exit;
    }
}
