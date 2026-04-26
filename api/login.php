<?php
header('Content-Type: application/json');
require_once 'db.php';

$input = json_decode(file_get_contents("php://input"), true);

// Validation des champs
if (!isset($input['phone']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Numéro ou mot de passe manquant.']);
    exit;
}

$phone = mysqli_real_escape_string($conn, $input['phone']);
$password = $input['password'];

// Recherche de l'utilisateur
$sql = "SELECT * FROM users WHERE phone = '$phone'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);

    if (password_verify($password, $user['password'])) {
        // Génération du token
        $token = bin2hex(random_bytes(32));

        // Enregistrement du token en base
        $userId = $user['id'];
        $update = "UPDATE users SET token = '$token' WHERE id = $userId";
        mysqli_query($conn, $update);

        unset($user['password']);
        $user['token'] = $token;

        echo json_encode([
            'message' => 'Connexion réussie',
            'user' => $user
        ]);
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Mot de passe incorrect.']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Utilisateur introuvable.']);
}
?>
