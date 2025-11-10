<?php
session_start();

if (isset($_SESSION['username']))
{
    $connectedUser = $_SESSION['username'];
    $greeting = "Bienvenu " . $connectedUser . ", tu nous a manqué !";
}
else
{
    $greeting = "Bienvenu sur notre site qui permet de partager des recettes de cuisine !<br>Vous pouvez consulter les recettes déposées par les membres de notre communauté en toute liberté.<br>Créez un compte pour partager votre recette préférée ou commenter celle des autres !";
}


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Livre de recettes</title>
</head>

<body>
    <header>
        <nav>
            <button><a href="signOut.php">Se déconnecter</a></button>
        </nav>
    </header>
    <main>
        <h1>Livre de recettes</h1>
        
        <p><?=$greeting?><br></p>
        <ul>
            <li><a href="signIn.php">Se connecter</a></li>
            <li><a href="signUp.php">Créer un compte</a></li>
            <li><a href="allRecipes.php">Toutes les recettes</a></li>
            <li><a href="allAuthors.php">Tous les auteurs</a></li>
        </ul>
    </main>
    <footer>

    </footer>

</body>

</html>