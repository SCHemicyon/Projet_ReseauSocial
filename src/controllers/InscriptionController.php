<?php
class InscriptionController extends Controller
{
    public function start()
    {
        $username = "";
        $password = "";
        $firstname = "";
        $lastname = "";
        $mail = "";

        $invalidLastname = "";
        $invalidFirstname = "";
        $invalidMail = "";
        $invalidUsername = "";

        try {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            // FAIRE LA SECURITE DANS LE USER.PHP ET UTILISER $user = new USER() ici
                if (isset($_POST['lastname'])) {
                    if (preg_match("/^[a-z ,.'-]{4,50}$/i", $_POST['lastname'])) {
                        $lastname = htmlspecialchars($_POST['lastname']);
                    } else {
                        $invalidLastname = "Caracteres invalides";
                    }
                }
                if (isset($_POST['firstname'])) {
                    if (preg_match("/^[a-z ,.'-]{4,50}$/i", $_POST['firstname'])) {
                        $firstname = htmlspecialchars($_POST['firstname']);
                    } else {
                        $invalidFirstname = "Caracteres invalides";
                    }
                }
                if (isset($_POST['mail']) && filter_var($_POST['mail'], FILTER_VALIDATE_EMAIL)) {
                    if (User::getUserbyMail($_POST['mail']) == null){
                         $mail = htmlspecialchars($_POST['mail']);
                    }
                    else{
                        $invalidMail = "Mail déjà utilisé";
                    }
                   

                } else {
                    $invalidMail = "Mail invalide";
                }
                if (isset($_POST['username'])) {
                    if (preg_match("/^[a-zA-Z0-9_ -]{4,25}$/", $_POST['username'])) {
                        if (User::getUserByUsername($_POST['username']) == null){
                            $username = htmlspecialchars($_POST['username']);
                        }
                        else {
                        $invalidUsername = "Nom d'utilisateur déjà utilisé";
                    }
                    } else {
                        $invalidUsername = "Caracteres invalides";
                    }
                }
                if (isset($_POST['password']) && strlen($_POST['password'])< 25) {
                    $password = htmlspecialchars($_POST['password']);
                }

                if ($username != "" && $password != "" && $firstname != "" && $lastname != "" && $mail != "") {
                    User::addUser($username, $password, $firstname, $lastname, $mail);
                    require_once(__DIR__ . "/../views/login.php");
                    exit;

                }
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        require_once(__DIR__ . "/../views/register.php");
    }
}
