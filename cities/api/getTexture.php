<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "appUser";
$password = "Password321";
$dbname = "cities_url";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

$sql = "SELECT city, url FROM urls";
$result = $conn->query($sql);

$textures = [];

if ($result->num_rows > 0)
{
    while ($row = $result->fetch_assoc())
    {
        $textures[] = $row;
    }
}

echo json_encode(['textures' => $textures]);

$conn->close();

?>