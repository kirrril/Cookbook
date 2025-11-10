<?php 
require_once "connectDatabase.php";
require_once "authCheck.php";

if (!$_SESSION['user_id'] && $_SERVER["REQUEST_METHOD"] == "POST")
{
    header("Location: signIn.php");
}


$recipeId = $_SESSION['recipe_id'];
$userId = $_SESSION['user_id'];
$commentText = $_SESSION['unsaved_comment'];

$sql = "INSERT INTO comments (recipe_id, user_id, comment_text) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $recipeId, $userId, $commentText);

if ($stmt->execute())
{
    header("Location: recipePage.php?id=" . $recipeId . "&comment_added=true");
    $_SESSION['unsaved_comment'] = "";
    exit;
}
else
{
    echo "Erreur lors de l'ajout du commentaire: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
