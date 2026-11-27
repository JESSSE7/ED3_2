<?php
require_once("./src/utils/SimpleLogger.php");
require_once("./src/persistence/MyConnection.php");
require_once("./src/persistence/entity/Degree.php");
require_once("./src/persistence/entity/User.php");
require_once("./src/persistence/entity/Artist.php");
require_once("./src/persistence/entity/Album.php");
require_once("./src/persistence/entity/Song.php");
require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositoryDegree.php");
require_once("./src/persistence/repository/RepositoryUser.php");
require_once("./src/persistence/repository/RepositoryArtist.php");
require_once("./src/persistence/repository/RepositoryAlbum.php");
require_once("./src/persistence/repository/RepositorySong.php");
require_once("./src/controller/Controller.php");
require_once("./src/controller/ControllerDegree.php");
require_once("./src/controller/ControllerUser.php");
require_once("./src/controller/ControllerArtist.php");
require_once("./src/controller/ControllerAlbum.php");
require_once("./src/controller/ControllerSong.php");
require_once("./src/FrontController.php");

SimpleLogger::getInstance()->info("Se ha creado el logger con exito", []);
MyConnection::getInstance()->connect();
SimpleLogger::getInstance()->info("Se ha probado la conexion con exito", []);
$frontController = new FrontController();
SimpleLogger::getInstance()->info("Se ha creado el frontController con exito", []);
