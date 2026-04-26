<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php';


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer toutes les compagnies
        $sql = "SELECT * FROM compagnies";
        $result = mysqli_query($conn, $sql);

        $data = [];
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }

        echo json_encode($data);
        break;

    case 'POST':
        // Ajouter une compagnie
        $input = json_decode(file_get_contents("php://input"), true);

        $required = ['name', 'agent_id', 'phone', 'email', 'address', 'longitude', 'latitude'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Champ '$field' manquant ou vide."]);
                exit;
            }
        }

        // Protection + nettoyage
        $name = mysqli_real_escape_string($conn, $input['name']);
        $agent_id = (int) $input['agent_id'];
        $phone = mysqli_real_escape_string($conn, $input['phone']);
        $email = mysqli_real_escape_string($conn, $input['email']);
        $address = mysqli_real_escape_string($conn, $input['address']);
        $longitude = (float) $input['longitude'];
        $latitude = (float) $input['latitude'];

        // Vérifier que l'agent existe
        $checkAgent = mysqli_query($conn, "SELECT id FROM users WHERE id = $agent_id AND role = 'AGENT'");
        if (mysqli_num_rows($checkAgent) == 0) {
            http_response_code(400);
            echo json_encode(['error' => "Aucun agent avec l’ID $agent_id."]);
            exit;
        }

        $sql = "INSERT INTO compagnies (name, agent_id, phone, email, address, longitude, latitude)
                VALUES ('$name', $agent_id, '$phone', '$email', '$address', $longitude, $latitude)";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['message' => 'Compagnie créée', 'id' => mysqli_insert_id($conn)]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur SQL']);
        }

        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
        break;
}
