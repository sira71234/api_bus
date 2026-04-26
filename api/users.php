<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php';


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer tous les utilisateurs
        $sql = "SELECT id, name, phone, role, created_at FROM users";
        $result = mysqli_query($conn, $sql);

        $users = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $users[] = $row;
            }
        }

        echo json_encode($users);
        break;

    case 'POST':
        // Créer un nouvel utilisateur
        $input = json_decode(file_get_contents('php://input'), true);

        if (
            !isset($input['name'], $input['password'], $input['phone'], $input['role']) ||
            empty($input['name']) || empty($input['password']) || empty($input['phone']) || empty($input['role'])
        ) {
            http_response_code(400);
            echo json_encode(['error' => 'Champs manquants ou vides.']);
            exit;
        }

        $name = mysqli_real_escape_string($conn, $input['name']);
        $password = password_hash($input['password'], PASSWORD_DEFAULT);
        $phone = mysqli_real_escape_string($conn, $input['phone']);
        $role = strtoupper(mysqli_real_escape_string($conn, $input['role']));

        $allowed_roles = ['ADMIN', 'CUSTOMER', 'AGENT'];
        if (!in_array($role, $allowed_roles)) {
            http_response_code(400);
            echo json_encode(['error' => 'Rôle invalide.']);
            exit;
        }

        $sql = "INSERT INTO users (name, password, phone, role, created_at) 
                VALUES ('$name', '$password', '$phone', '$role', NOW())";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['message' => 'Utilisateur créé', 'id' => mysqli_insert_id($conn)]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de l\'insertion']);
        }

        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
        break;
}
