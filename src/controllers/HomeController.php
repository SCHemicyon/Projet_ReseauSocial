<?php
class HomeController extends Controller
{
    public function start()
    {
        $title = "";
        $content = "";

        $invalidTitle = "";
        $invalidContent = "";
        $modaleID = null;

        if (!isset($_SESSION['published_posts'])) {
            $_SESSION['published_posts'] = "";
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                if (isset($_POST['title'])) {
                    $title = htmlspecialchars($_POST['title']);
                }
                if (isset($_POST['content'])) {
                    $content = htmlspecialchars($_POST['content']);
                }
                if ($title != "" && $content != "") {

                    Post::addPost($_SESSION["user"][0]["id"], $title, $content);
                }
                if (isset($_POST['delete'])) {
                    Post::deletePost($_POST['delete']);
                }
                if (isset($_POST['modify'])) {
                    $modaleID = $_POST['modify'];
                   
                }
                if (isset($_POST['cancel'])) {
                    $modaleID = null;
                }
                if (isset($_POST['confirm'])) {

                    if (isset($_POST['modified_title']) && isset($_POST['modified_content'])) {
                        if ($_POST['modified_title'] != "" && $_POST['modified_content'] != "") {
                            $title = htmlspecialchars($_POST['modified_title']);
                            $content = htmlspecialchars($_POST['modified_content']);

                            Post::modifyPost((int)$_POST['confirm'], $title, $content);

                            $modaleID = null;
                        } else {

                            $modaleID = $_POST['confirm'];
                            $invalidTitle = "Veuillez remplir ce champ";
                            $invalidContent = "Veuillez remplir ce champ";
                        }
                    }
                }
            }
            $_SESSION["published_posts"] = Post::getPosts();
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        require_once(__DIR__ . "/../views/home.php");
    }
}
