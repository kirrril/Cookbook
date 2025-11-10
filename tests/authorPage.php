<?php
require_once "connectDatabase.php";

$authorId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($authorId === false || $authorId === null) {
    die("L'auteur n'est pas trouvé");
}

$sqlAuthor = "SELECT * FROM users WHERE id = ?";
$stmtAuthor = $conn->prepare($sqlAuthor);
$stmtAuthor->bind_param("i", $authorId);
$stmtAuthor->execute();
$resultAuthor = $stmtAuthor->get_result();
$author = $resultAuthor->fetch_assoc();

$sqlRecipes = "SELECT id, dish_name, is_public FROM recipes WHERE user_id = ?";
$stmtRecipes = $conn->prepare($sqlRecipes);
$stmtRecipes->bind_param("i", $authorId);
$stmtRecipes->execute();
$resultRecipes = $stmtRecipes->get_result();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Auteur : <?= htmlspecialchars($author["username"]) ?></title>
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
                <li><a href="allAuthors.php">Auteurs</a></li>
                <li>Auteur : <?= htmlspecialchars($author["username"]) ?></li>
            </ul>
        </nav>
        <h1><?= htmlspecialchars($author["username"]) ?></h1>
        <h3>Recettes</h3>
        <ul>
            <?php
            if ($resultRecipes->num_rows > 0)
            {
                $foundPublicRecipes = false;
                while ($row = $resultRecipes->fetch_assoc())
                {
                    if ($row["is_public"])
                    {
                        echo '<li><a href="recipePage.php?id=' . htmlspecialchars($row["id"]) . '">' . htmlspecialchars($row["dish_name"]) . '</a></li>';
                        $foundPublicRecipes = true;
                    }
                }
                
                if (!$foundPublicRecipes)
                {
                    echo "<li>" . htmlspecialchars($author["username"]) . " n'a pas publié de recettes </li>";
                }
            }
            else
            {
                echo '<li>' . htmlspecialchars($author["username"]) . ' n\'a pas publié de recettes </li>';
            }
            ?>
        </ul>
    </main>
    <footer>

    </footer>
</body>

</html>