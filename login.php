<?php
session_start();

// Connexion via Cloud SQL (socket Unix sur Cloud Run, localhost en local)
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'test_db';
$user = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$username = $_POST['username'];
$password_input = $_POST['password'];

// Requête sécurisée avec requête préparée (anti-injection SQL)
$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Vérification du mot de passe hashé (utiliser password_hash() pour créer les users)
    if (password_verify($password_input, $row['password'])) {
        $_SESSION['user'] = $username;
        header("Location: accueil.php");
        exit();
    }
}

echo "Nom d'utilisateur ou mot de passe incorrect";

$stmt->close();
$conn->close();
?>
