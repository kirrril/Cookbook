<?php
require_once "connectDatabase.php";

$sqlAuthors = "SELECT id, username FROM users";
$authors = $conn->query($sqlAuthors);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tous les auteurs</title>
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
                <li>Auteurs</li>
            </ul>
        </nav>
        <h1>Tous les auteurs</h1>
        <?php if ($authors->num_rows > 0): ?>
            <ul>
                <?php while ($row = $authors->fetch_assoc()): ?>
                    <li><a href="authorPage.php?id=<?= htmlspecialchars($row["id"]) ?>"><?= htmlspecialchars($row["username"]) ?></a></li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </main>
    <footer>

    </footer>
</body>

</html>