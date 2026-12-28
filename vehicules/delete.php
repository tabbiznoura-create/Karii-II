<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

// Récupérer l'immatriculation depuis l'URL
$immatriculation = $_GET['immatriculation'] ?? '';

// Vérifier le format de l'immatriculation
if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
    redirect('index.php');
}

// Vérifier si la voiture existe
$sql = "SELECT COUNT(*) FROM voiture
        WHERE immatriculation = :immatriculation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':immatriculation' => $immatriculation
]);

$voiture_existe = $stmt->fetchColumn();

if ($voiture_existe == 0) {
    redirect('index.php');
}

// Vérifier si la voiture possède des réservations
$sql = "SELECT COUNT(*) FROM reservation
        WHERE immatriculation = :immatriculation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':immatriculation' => $immatriculation
]);

$nombre_reservations = $stmt->fetchColumn();

if ($nombre_reservations > 0) {
    redirect('index.php?erreur=reservations');
}

// Supprimer la voiture
$sql = "DELETE FROM voiture
        WHERE immatriculation = :immatriculation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':immatriculation' => $immatriculation
]);

redirect('index.php?success=suppression');

?>