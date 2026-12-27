<?php 
require_once __DIR__ . '/../config/db.php';

try{
$pdo = db();

$sql = "SELECT e.id_entretien,
               e.date_prévue, 
               e.date_realisation, 
               e.cout, 
               v.immatriculation 
        FROM entretien e
        JOIN voiture v ON e.immatriculation = v.immatriculation
        ORDER BY e.id_entretien DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$entretiens = $stmt->fetchAll();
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
    <title>Kari - Gestion des entretiens</title>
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
            <a href="index.php">Entretiens</a>
            <a href="../paiements/index.php">Paiements</a>

        </nav>
    </header>

    <main>
        <h2>Gestion des entretiens</h2>
        <p>Suivre la maintenance des véhicules</p>

        <a href="create.php" class="btn">+ Ajouter un entretien</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Véhicule</th>
                    <th>Date prévue</th>
                    <th>Date réalisation</th>
                    <th>Coût</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($entretiens) > 0): ?>

                <?php foreach ($entretiens as $entretien): ?>

                <tr>
                    <td><?= (int) $entretien['id_entretien'] ?></td>
                    <td><?= e($entretien['immatriculation']) ?></td>
                    <td><?= e($entretien['date_prévue']) ?></td>
                    <td><?= e($entretien['date_realisation'] ?? 'Non réalisée') ?></td>
                    <td><?= (int) $entretien['cout'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($entretien['id_entretien'])?>">Modifier</a>
                        <a href="delete.php?id=<?= urlencode($entretien['id_entretien'])?>">Supprimer</a>
                    </td>
                </tr>

                <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">Aucun voiture trouvé.</td>
                    </tr>

            <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
