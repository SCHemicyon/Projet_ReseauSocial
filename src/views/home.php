<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="/css/index.css">
</head>

<body>
    <?php require_once(__DIR__ . "/partials/header.php"); ?>
    <main class="homemain">
        <h2>Bienvenue <?= $_SESSION["user"][0]["username"]  ?></h2>

        <a href="/logout">Déconnexion</a>

        <form class="publish" method="post">
            <input name="title" required type="text" placeholder="Titre">
            <textarea name="content" required id="content" placeholder="Inserez votre message..."></textarea>
            <button>Publier</button>
        </form>

        <div>
            <?php

            foreach (($_SESSION["published_posts"]) as $post) { ?>
                <form class='publication' method='post'>
                    <div>
                        <h3> <?= $post["title"] ?> </h3>
                        <p> <?= $post["content"] ?> </p>
                        <p class='by'>publié par : <?= $post["username"] ?> </p>
                    </div>

                    <?php
                    if ($post["username"] == $_SESSION["user"][0]["username"]) { ?>
                        <div class='btns'>
                            <button type="submit" name="modify" value="<?= $post['id'] ?>">Modifier</button>
                            <button name='delete' value='<?= $post['id'] ?>'>Supprimer</button>
                        </div>
                    <?php } ?>

                </form>


                
                    <form method="post" class="modale <?= ($modaleID == $post['id'] ? 'active' : '') ?>" id="modale<?= $post['id'] ?>">
                        <div>
                            <?php echo "<span style='color: red;'>" . $invalidTitle . "</span>"; ?>
                            <input name="modified_title" type="text" placeholder="<?= $post['title'] ?>">
                            <?php echo "<span style='color: red;'>" . $invalidContent . "</span>"; ?>
                            <textarea name="modified_content" id="txt<?= $post['id'] ?>" placeholder="<?= $post['content'] ?>"></textarea>


                            <button name="cancel" value="<?= $post['id'] ?>">Annuler</button>
                            <button name="confirm" value="<?= $post['id'] ?>">Confirmer</button>
                        </div>
                    </form>
                <?php }  ?>

        </div>



    </main>
    <?php require_once(__DIR__ . "/partials/footer.php"); ?>
</body>

</html>