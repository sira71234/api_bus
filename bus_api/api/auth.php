<?php
header('Content-Type: application/json');
require_once 'db.php';

// Vérifie si un token est présent dans les headers
$headers = getallheaders();
if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Token d\'authentification manquant.']);
    exit;
}

// Extraire le token de l'en-tête
$authHeader = $headers['Authorization'];
if (strpos($authHeader, 'Bearer ') !== 0) {
    http_response_code(401);
    echo json_encode(['error' => 'Format du token invalide.']);
    exit;
}

$token = substr($authHeader, 7); // Retire "Bearer "

// Vérifie si le token existe dans la base de données
$sql = "SELECT * FROM users WHERE token = '$token'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) === 1) {
    $authUser = mysqli_fetch_assoc($result); // Utilisateur authentifié
    // Tu peux utiliser $authUser dans tes routes protégées
} else {
    http_response_code(401);
    echo json_encode(['error' => 'Token invalide ou expiré.']);
    exit;
}
?>
