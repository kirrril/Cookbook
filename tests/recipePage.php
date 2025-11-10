<?php
session_start();
require_once 'connectDatabase.php';


$recipeId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($recipeId === false || $recipeId === null) {
    die("Id de recette invalide");
}

$sqlRecipe = "SELECT * FROM recipes WHERE id = ?";
$stmtRecipe = $conn->prepare($sqlRecipe);
$stmtRecipe->bind_param("i", $recipeId);
$stmtRecipe->execute();
$resultRecipe = $stmtRecipe->get_result();
$recipe = $resultRecipe->fetch_assoc();

if (!$recipe) {
    die("La recette n'a pas été trouvée");
}

$sqlAuthor = "SELECT * FROM users WHERE id = ?";
$stmtAuthor = $conn->prepare($sqlAuthor);
$stmtAuthor->bind_param('i', $recipe['user_id']);
$stmtAuthor->execute();
$resultAuthor = $stmtAuthor->get_result();
$author = $resultAuthor->fetch_assoc();

$sqlIngredients = "SELECT I.ingredient FROM ingredients AS I JOIN recipes_ingredients AS RI ON I.id = RI.ingredient_id WHERE RI.recipe_id = ?";
$stmtIngredients = $conn->prepare($sqlIngredients);
$stmtIngredients->bind_param('i', $recipeId);
$stmtIngredients->execute();
$resultIngredients = $stmtIngredients->get_result();

$sqlUtensils = "SELECT U.utensil FROM utensils AS U JOIN recipes_utensils AS RU ON U.id = RU.utensil_id WHERE RU.recipe_id = ?";
$stmtUtensils = $conn->prepare($sqlUtensils);
$stmtUtensils->bind_param('i', $recipeId);
$stmtUtensils->execute();
$resultUtensils = $stmtUtensils->get_result();

$sqlComments = "SELECT * FROM comments WHERE recipe_id = ? ORDER BY id DESC";
$stmtComments = $conn->prepare($sqlComments);
$stmtComments->bind_param('i', $recipeId);
$stmtComments->execute();
$recipeComments = $stmtComments->get_result();

$unsavedComment = "";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($recipe["dish_name"]) ?></title>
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
                <li><a href="allRecipes.php">Recettes</a></li>
                <li>Recette : <?= htmlspecialchars($recipe["dish_name"]) ?></li>
            </ul>
        </nav>
        <h1><?= htmlspecialchars($recipe["dish_name"]) ?></h1>
        <p>Publié par <?= htmlspecialchars($author["username"]) ?> </p>
        <h3>Ingrédients</h3>
        <ul>
            <?php while ($row = $resultIngredients->fetch_assoc()): ?>
                <li><?= htmlspecialchars($row["ingredient"]) ?></li>
            <?php endwhile; ?>
        </ul>
        <h3>Ustensiles</h3>
        <ul>
            <?php while ($row = $resultUtensils->fetch_assoc()): ?>
                <li><?= htmlspecialchars($row["utensil"]) ?></li>
            <?php endwhile; ?>
        </ul>
        <h3>Préparation</h3>
        <p><?= htmlspecialchars($recipe["cooking"]) ?></p>
        <h3>Laisser un commentaire</h3>
        <form action="processComment.php" method="POST">
            <input type="hidden" name="recipe_id" value="<?= htmlspecialchars($recipe['id']) ?>">
            <textarea name="comment_text" rows="4" cols="50" placeholder="Écrivez votre commentaire ici..." required><?= htmlspecialchars($unsavedComment) ?></textarea>
            <br>
            <button type="submit">Envoyer</button>
        </form>

        <?php if($recipeComments->num_rows > 0): ?>
        <h3>Commentaires</h3>
        <ul>
            <?php while ($comment = $recipeComments->fetch_assoc()): ?>
                <?php
                $authorId = $comment['user_id'];
                $sqlCommentAuthor = "SELECT username FROM users WHERE id = ?";
                $stmtCommentAuthor = $conn->prepare($sqlCommentAuthor);
                $stmtCommentAuthor->bind_param('i', $authorId);
                $stmtCommentAuthor->execute();
                $commentAuthorResult = $stmtCommentAuthor->get_result();
                $commentAuthor = $commentAuthorResult->fetch_assoc();
                $username = $commentAuthor['username'];
                ?>
                <li>Publié par <b><?=$username?></b></li>
                <li><?=$comment['comment_text']?></li>
                <br>
            <?php endwhile; ?>
        </ul>
        <?php endif; ?>
    </main>
    <footer>

    </footer>
</body>

</html>