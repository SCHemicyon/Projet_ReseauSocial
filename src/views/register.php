<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="/css/index.css">
</head>

<body>
    <?php require_once(__DIR__ . "/partials/header.php"); ?>
    <main>
        <form class="register" method="post">
            <h2>Inscription</h2>

            <label for="lastname">Nom</label>
            <?php echo "<span style='color: red;'>". $invalidLastname . "</span>";?>
            <input required ="text" name=lastname id="lastname">
            

            <label for="firstname">Prenom</label>
            <?php echo "<span style='color: red;'>". $invalidFirstname . "</span>";?>
            <input required type="text" name=firstname id="firstname">
            
            <label for="mail">Mail</label>
            <?php echo "<span style='color: red;'>". $invalidMail . "</span>";?>
            <input required type="email" name="mail" id="mail">

            <label for="username">Nom d'utilisateur</label>
            <?php echo "<span style='color: red;'>". $invalidUsername . "</span>";?>
            <input required type="text" name=username id="username">

            <label for="password">Mot de passe</label>
            <input required type="password" name=password id="password">

            <button>S'inscrire</button>

            <a href="/">Déjà un compte ? Connectez-vous</a>

        </form>
</main>
    <?php require_once(__DIR__ . "/partials/footer.php"); ?>
</body>

</html>