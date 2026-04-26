<?php
// Paramètres de connexion
$host = 'localhost';
$user = 'root';      
$pass = '';         
$dbname = 'bus_voyages';

// Connexion à la base avec mysqli
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Vérification de la connexion
if (!$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur de connexion à la base de données : ' . mysqli_connect_error()]);
    exit();
}
