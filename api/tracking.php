<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php';


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer tous les voyages
        $sql = "SELECT * FROM tracking";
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
        // Ajouter un voyage
        $input = json_decode(file_get_contents("php://input"), true);

        $required = [
            'compagnie_id', 'materials_id', 'country_departure', 'city_departure',
            'country_arrival', 'city_arrival', 'day', 'start_time', 'status', 'amount'
        ];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Champ '$field' manquant ou vide."]);
                exit;
            }
        }

        $compagnie_id = (int) $input['compagnie_id'];
        $materials_id = (int) $input['materials_id'];
        $country_departure = mysqli_real_escape_string($conn, $input['country_departure']);
        $city_departure = mysqli_real_escape_string($conn, $input['city_departure']);
        $country_arrival = mysqli_real_escape_string($conn, $input['country_arrival']);
        $city_arrival = mysqli_real_escape_string($conn, $input['city_arrival']);
        $day = mysqli_real_escape_string($conn, $input['day']);
        $start_time = mysqli_real_escape_string($conn, $input['start_time']);
        $end_time = isset($input['end_time']) ? mysqli_real_escape_string($conn, $input['end_time']) : null;
        $status = strtoupper(mysqli_real_escape_string($conn, $input['status']));
        $amount = (float) $input['amount'];
        $note = isset($input['note']) ? mysqli_real_escape_string($conn, $input['note']) : '';

        $allowed_status = ['IN_PROGRESS', 'PENDING', 'CANCELLED', 'COMPLETED'];
        if (!in_array($status, $allowed_status)) {
            http_response_code(400);
            echo json_encode(['error' => "Statut '$status' invalide."]);
            exit;
        }

        $sql = "INSERT INTO tracking (
                    compagnie_id, materials_id, country_departure, city_departure,
                    country_arrival, city_arrival, day, start_time, end_time,
                    status, amount, note, date
                ) VALUES (
                    $compagnie_id, $materials_id, '$country_departure', '$city_departure',
                    '$country_arrival', '$city_arrival', '$day', '$start_time',
                    " . ($end_time ? "'$end_time'" : "NULL") . ", 
                    '$status', $amount, '$note', NOW()
                )";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['message' => 'Voyage ajouté', 'id' => mysqli_insert_id($conn)]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur SQL : ' . mysqli_error($conn)]);
        }

        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
        break;
}
