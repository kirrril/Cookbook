<?php
require_once "connectDatabase.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST["username"]);
    $_SESSION['username'] = $username;
    $password = htmlspecialchars($_POST["password"]);

    $checkSql = "SELECT id, password FROM users WHERE username = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows === 1) {
        $user = $checkResult->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            if (isset($_SESSION['redirect_to'])) {
                $redirection = $_SESSION['redirect_to'];
                unset($_SESSION['redirect_to']);
                header("Location: $redirection");
                exit;
            } else {
                header("Location: dashboard.php");
                exit;
            }
        }
    }

    echo "Nom d'utilisateur ou mot de passe incorrect. Vérifiez votre saisie ou créez un nouveau compte.";

    $checkStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Se connecter</title>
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
                <li>Se connecter</li>
            </ul>
        </nav>
        <form action="signIn.php" method="POST">
            <div>
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password">
            </div>
            <button type="submit">Se connecter</button>
        </form>
    </main>
    <footer>

    </footer>
</body>

</html>