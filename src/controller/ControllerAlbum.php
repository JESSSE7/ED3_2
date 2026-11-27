<?php
class ControllerAlbum extends Controller
{
    private static ?ControllerAlbum $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryAlbum();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getArtistId() <= 0) throw new Exception("Se debe seleccionar un artista");
        if ($object->getTitle() === "") throw new Exception("Se debe proporcionar un titulo");
        if ($object->getReleaseYear() < 1900) throw new Exception("Se debe proporcionar un anio valido");
        if ($object->getGenre() === "") throw new Exception("Se debe proporcionar un genero");
        return true;
    }

    public function main(): void
    {
        $listAlbum = [];
        $artistNames = [];
        $errors = [];
        try {
            $listAlbum = $this->getRepository()->getAll();
            foreach ((new RepositoryArtist())->getAll() as $artist) {
                $artistNames[$artist->getId()] = $artist->getName();
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/album/MainAlbumView.php");
    }

    public function new(): void
    {
        $titleDlg = "Agregar album";
        $objAlbum = new Album();
        $listArtist = [];
        $errors = [];
        try {
            $listArtist = (new RepositoryArtist())->getAll();
            if (!empty($_POST)) {
                $objAlbum->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objAlbum->setArtistId((int) $_POST["artist_id"]);
                $objAlbum->setTitle($_POST["title"]);
                $objAlbum->setReleaseYear((int) $_POST["release_year"]);
                $objAlbum->setGenre($_POST["genre"]);
                $this->save($objAlbum);
                SimpleLogger::getInstance()->info("Album guardado", ["title" => $objAlbum->getTitle()]);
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
        require_once("./view/album/dataAlbumView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar album";
        $objAlbum = new Album();
        $listArtist = [];
        $errors = [];
        try {
            $listArtist = (new RepositoryArtist())->getAll();
            if (!empty($_POST)) {
                $objAlbum = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/album/dataAlbumView.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) {
                $this->repository->delete((int) $_POST["id"]);
                SimpleLogger::getInstance()->info("Album eliminado", ["id" => $_POST["id"]]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("No se pudo eliminar el album", ["error" => $ex->getMessage()]);
        }
        if (!headers_sent()) {
            header("Location: ./main");
        } else {
            echo "<script>window.location.href='./main';</script>";
        }
        exit;
    }
}
