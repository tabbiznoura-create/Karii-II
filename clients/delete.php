<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

// Récupérer l'ID depuis l'URL
$id_client = $_GET['id'] ?? '';

// Vérifier si l'ID est valide
$id_valide = filter_var($id_client, FILTER_VALIDATE_INT);

if ($id_valide === false || $id_valide <= 0) {
    redirect('index.php');
}

// Vérifier si le client existe
$sql = "SELECT COUNT(*) FROM client
        WHERE id_client = :id_client";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_client' => $id_client
]);

if ($stmt->fetchColumn() == 0) {
    redirect('index.php');
}

// Vérifier si le client possède des réservations
$sql = "SELECT COUNT(*) FROM reservation
        WHERE id_client = :id_client";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_client' => $id_client
]);

$nombre_reservations = $stmt->fetchColumn();

if ($nombre_reservations > 0) {

    // Refuser la suppression
    redirect('index.php?erreur=reservations');

}

// Supprimer le client
$sql = "DELETE FROM client
        WHERE id_client = :id_client";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_client' => $id_client
]);

redirect('index.php?success=suppression');

?>