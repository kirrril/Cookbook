<?php
require_once "connectDatabase.php";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = htmlspecialchars($_POST["username"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = $_POST["password"];

    $checkSql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0)
    {
        die("Un compte associé à ce nom d'utilisateur ou mot de passe existe déjà");
    }

    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    $insertSql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $insertStmt = $conn->prepare($insertSql);
    $insertStmt->bind_param("sss", $username, $email, $hashPassword);

    if ($insertStmt->execute())
    {
        echo "Le compte à été crée !";
        header("Location: index.php");
    }
    else
    {
        echo "Echec de création de compte :" . $insertStmt->error;
    }

    $insertStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Créer un compte</title>
</head>

<body>
    <header>
        <nav>

        </nav>
    </header>
    <main>
        <nav>
            <ul>
                <li><a href="index.php">Acceuil</a></li>
                <li>Créer un compte</li>
            </ul>
        </nav>
        <h1>Créer un compte</h1>
        <form action="signUp.php" method="POST">
            <div>
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Créer</button>
        </form>
    </main>
    <footer>

    </footer>
</body>

</html>