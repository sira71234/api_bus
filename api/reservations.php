<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'auth.php';


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Récupérer toutes les réservations
        $sql = "SELECT * FROM reservation";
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
        // Ajouter une réservation
        $input = json_decode(file_get_contents("php://input"), true);

        $required = ['customer_id', 'tracking_id', 'payment_status'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || empty($input[$field])) {
                http_response_code(400);
                echo json_encode(['error' => "Champ '$field' manquant ou vide."]);
                exit;
            }
        }

        $customer_id = (int) $input['customer_id'];
        $tracking_id = (int) $input['tracking_id'];
        $additional_amount = isset($input['additional_amount']) ? (float) $input['additional_amount'] : 0;
        $payment_status = strtoupper(mysqli_real_escape_string($conn, $input['payment_status']));
        $commentaires = isset($input['commentaires']) ? mysqli_real_escape_string($conn, $input['commentaires']) : '';

        $allowed_status = ['PAID', 'UNPAID'];
        if (!in_array($payment_status, $allowed_status)) {
            http_response_code(400);
            echo json_encode(['error' => "Statut de paiement invalide."]);
            exit;
        }

        // Vérifier si le client existe
        $checkUser = mysqli_query($conn, "SELECT id FROM users WHERE id = $customer_id AND role = 'CUSTOMERS'");
        if (mysqli_num_rows($checkUser) == 0) {
            http_response_code(404);
            echo json_encode(['error' => "Client introuvable."]);
            exit;
        }

        // Vérifier si le voyage existe
        $checkTracking = mysqli_query($conn, "SELECT id FROM tracking WHERE id = $tracking_id");
        if (mysqli_num_rows($checkTracking) == 0) {
            http_response_code(404);
            echo json_encode(['error' => "Voyage introuvable."]);
            exit;
        }

        $sql = "INSERT INTO reservation (
                    customer_id, tracking_id, additional_amount, payment_status, date, commentaires
                ) VALUES (
                    $customer_id, $tracking_id, $additional_amount, '$payment_status', NOW(), '$commentaires'
                )";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['message' => 'Réservation enregistrée', 'id' => mysqli_insert_id($conn)]);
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
