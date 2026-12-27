<?php
require_once __DIR__ . '/../config/db.php';

try {
$pdo = db();

$sql = "SELECT 
            p.id_paiement,
            p.montant,
            p.mode_paiement,
            p.id_paiement,
            p.date_paiement,
            r.id_reservation

            FROM paiement p
            INNER JOIN reservation r ON r.id_reservation = r.id_reservation
            ORDER BY p.id_paiement DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$paiements = $stmt->fetchAll();
} catch (PDOException $e) {

    $erreur = "Une erreur est survenue. Veuillez réessayer.";
    $voitures = [];

}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari - Gestion des paiements</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Kari</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../vehicules/index.php">Voitures</a>
            <a href="../reservations/index.php">Réservations</a>
            <a href="../entretiens/index.php">Entretiens</a>
            <a href="index.php">Paiements</a>
        </nav>
    </header>

    <main>
        <h2>Gestion des paiements</h2>
        <p>Suivre les paiements des réservations</p>

        <a href="create.php" class="btn">+ Ajouter un paiement</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Réservation</th>
                    <th>Montant</th>
                    <th>Date paiement</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($paiements) > 0): ?>

                <?php foreach ($paiements as $paiement): ?>

                <tr>
                    <td><?= (int) $paiement['id_paiement'] ?></td>
                    <td>Réservation #<?= (int) $paiement['id_reservation'] ?></td>
                    <td><?= (int) $paiement['montant'] ?> DH</td>
                    <td><?= e($paiement['date_paiement'])?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $paiement['id_paiement'] ?>">Modifier</a>
                        <a href="delete.php?id=<?= (int) $paiement['id_paiement'] ?>">Supprimer</a>
                    </td>
                </tr>

                <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">Aucun paiement troubée.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
