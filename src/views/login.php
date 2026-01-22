<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet Reseau Social</title>
    <link rel="stylesheet" href="/css/index.css">
</head>



<body>
    <?php require_once(__DIR__ . "/partials/header.php"); ?>
    <main>

        <form class="login" method="post">
            <div class="loginimg">
                <img src="/img/group.png" alt="userimg">
            </div>
            <h2>CONNEXION</h2>
            <?php echo "<p style='color: red;'>". $invalidLogin . "</p>";?>

            <input name="username" required type="text" placeholder="👤   Nom d'utilisateur">
            <input name="password" required type="password" placeholder="🔑   Mot de passe">

            <button>CONNEXION</button>

            <a href="/inscription">Inscription</a>

        </form>

    </main>
    <?php require_once(__DIR__ . "/partials/footer.php"); ?>
</body>



</html>