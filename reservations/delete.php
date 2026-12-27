<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$id_reservation = $_GET['id'] ?? '';

$id_valide = filter_var($id_reservation, FILTER_VALIDATE_INT);

if ($id_valide === false || $id_valide <= 0) {
    redirect('index.php');
}

$sql = "DELETE FROM reservation
        WHERE id_reservation = :id_reservation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_reservation' => $id_valide
]);

redirect('index.php?success=suppression');

?>