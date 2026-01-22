<?php

class MainController extends Controller
{
    public function start()
    {
        $username = "";
        $password = "";
        $invalidLogin = "";

        try {
            if (!isset($_SESSION['user'])) {
                $_SESSION['user'] = "";
            }

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                if (isset($_POST['username'])) {
                    $username = htmlspecialchars($_POST['username']);
                }
                if (isset($_POST['password'])) {
                    $password = htmlspecialchars($_POST['password']);
                }
                if ($username != "" && $password != "") {
                    $_SESSION["user"] = User::getUserByUsername_Password($username, $password);
                    if ($_SESSION["user"] != null) {
                        header('Location: /home');
                        exit;
                    } else {
                        $invalidLogin = "Utilisateur ou mot de passe incorrect";
                    }
                }
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }

        // On importe la vue de la page correspondante, qui aura accès à nos variables créées plus haut
        require(__DIR__ . "/../views/login.php");
    }
}
