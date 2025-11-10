<?php
require_once "connectDatabase.php";

$getDishes = "SELECT id, dish_name FROM recipes WHERE is_public = 1";
$dishNames = $conn->query($getDishes);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Toutes les recettes</title>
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
                <li>Recettes</li>
            </ul>
        </nav>
        <h1>Toutes les recettes</h1>
        <?php if ($dishNames->num_rows > 0): ?>
            <ul>
                <?php while ($row = $dishNames->fetch_assoc()): ?>
                    <li><a href="recipePage.php?id=<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['dish_name']) ?></a></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <h2>Aucune recette trouvée</h2>
        <?php endif; ?>
    </main>
    <footer>

    </footer>
</body>

</html>