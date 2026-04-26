<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php'; // Vérifie que l'utilisateur est bien connecté

$userId = $authUser['id']; // Vient de auth.php

// Supprime le token en base
$sql = "UPDATE users SET token = NULL WHERE id = $userId";
mysqli_query($conn, $sql);

echo json_encode(['message' => 'Déconnexion réussie.']);
?>
