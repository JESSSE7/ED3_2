<?php
class ControllerSong extends Controller
{
    private static ?ControllerSong $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositorySong();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) throw new Exception("el ID del objeto no es valido");
        if ($object->getAlbumId() <= 0) throw new Exception("Se debe seleccionar un album");
        if ($object->getTitle() === "") throw new Exception("Se debe proporcionar un titulo");
        if ($object->getDurationSec() <= 0) throw new Exception("Se debe proporcionar una duracion valida");
        if ($object->getTrackNumber() <= 0) throw new Exception("Se debe proporcionar el numero de pista");
        return true;
    }

    public function main(): void
    {
        $listSong = [];
        $albumTitles = [];
        $errors = [];
        try {
            $listSong = $this->getRepository()->getAll();
            foreach ((new RepositoryAlbum())->getAll() as $album) {
                $albumTitles[$album->getId()] = $album->getTitle();
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/song/MainSongView.php");
    }

    public function new(): void
    {
        $titleDlg = "Agregar cancion";
        $objSong = new Song();
        $listAlbum = [];
        $errors = [];
        try {
            $listAlbum = (new RepositoryAlbum())->getAll();
            if (!empty($_POST)) {
                $objSong->setId(isset($_POST["id"]) ? (int) $_POST["id"] : 0);
                $objSong->setAlbumId((int) $_POST["album_id"]);
                $objSong->setTitle($_POST["title"]);
                $objSong->setDurationSec((int) $_POST["duration_sec"]);
                $objSong->setTrackNumber((int) $_POST["track_number"]);
                $this->save($objSong);
                SimpleLogger::getInstance()->info("Cancion guardada", ["title" => $objSong->getTitle()]);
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
        require_once("./view/song/dataSongView.php");
    }

    public function edit(): void
    {
        $titleDlg = "Editar cancion";
        $objSong = new Song();
        $listAlbum = [];
        $errors = [];
        try {
            $listAlbum = (new RepositoryAlbum())->getAll();
            if (!empty($_POST)) {
                $objSong = $this->getRepository()->getById((int) $_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/song/dataSongView.php");
    }

    public function delete(): void
    {
        try {
            if (!empty($_POST)) {
                $this->repository->delete((int) $_POST["id"]);
                SimpleLogger::getInstance()->info("Cancion eliminada", ["id" => $_POST["id"]]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("No se pudo eliminar la cancion", ["error" => $ex->getMessage()]);
        }
        if (!headers_sent()) {
            header("Location: ./main");
        } else {
            echo "<script>window.location.href='./main';</script>";
        }
        exit;
    }
}
