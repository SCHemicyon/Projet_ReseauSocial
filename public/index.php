<?php
require_once(__DIR__ . "/../src/models/Db.php");
require_once(__DIR__ . "/../src/models/repository/UserRepository.php");
require_once(__DIR__ . "/../src/models/entity/User.php");
require_once(__DIR__ . "/../src/models/repository/PostRepository.php");
require_once(__DIR__ . "/../src/models/entity/Post.php");
require_once(__DIR__ . "/../src/controllers/Controller.php");
require_once(__DIR__ . "/../src/controllers/MainController.php");
require_once(__DIR__ . "/../src/controllers/InscriptionController.php");
require_once(__DIR__ . "/../src/controllers/HomeController.php");
require_once(__DIR__ . "/../src/controllers/LogoutController.php");
require_once(__DIR__ . "/../src/core/Router.php");

session_start();

try{
   $app = new Router();
   $app->start();
}
catch(PDOException $e){
    die($e->getMessage());
}

?>