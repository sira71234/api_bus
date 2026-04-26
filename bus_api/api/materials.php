<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php';


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer tous les véhicules
        $sql = "SELECT * FROM materials";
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
        // Ajouter un véhicule
        $input = json_decode(file_get_contents("php://input"), true);

        $required = ['name', 'driver_name', 'driver_phone', 'plate', 'compagnie_id', 'capacity'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Champ '$field' manquant ou vide."]);
                exit;
            }
        }

        $name = mysqli_real_escape_string($conn, $input['name']);
        $driver_name = mysqli_real_escape_string($conn, $input['driver_name']);
        $driver_phone = mysqli_real_escape_string($conn, $input['driver_phone']);
        $plate = mysqli_real_escape_string($conn, $input['plate']);
        $compagnie_id = (int) $input['compagnie_id'];
        $capacity = (int) $input['capacity'];

        // Vérifier que la compagnie existe
        $checkCompagnie = mysqli_query($conn, "SELECT id FROM compagnies WHERE id = $compagnie_id");
        if (mysqli_num_rows($checkCompagnie) == 0) {
            http_response_code(400);
            echo json_encode(['error' => "Compagnie avec l'ID $compagnie_id introuvable."]);
            exit;
        }

        $sql = "INSERT INTO materials (name, driver_name, driver_phone, plate, capacity, compagnie_id)
                VALUES ('$name', '$driver_name', '$driver_phone', '$plate', $capacity, $compagnie_id)";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['message' => 'Véhicule ajouté', 'id' => mysqli_insert_id($conn)]);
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
