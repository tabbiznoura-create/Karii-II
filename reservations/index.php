<?php

require_once __DIR__ . '/../config/db.php';
try {
$pdo = db();

$sql = "SELECT r.id_reservation,
                r.date_emprunt,
                r.date_retour,
                c.nom,
                c.prenom,
                v.immatriculation,
                v.marque
            
        FROM reservation r
        INNER JOIN client c ON r.id_client = c.id_client
        INNER JOIN voiture v ON r.immatriculation = v.immatriculation
        ORDER BY r.id_reservation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$reservations = $stmt->fetchAll();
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
    <title>Kari - Gestion des réservations</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Kari</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="/clients/index.php">Clients</a>
            <a href="../vehicules/index.php">Voitures</a>
            <a href="index.php">Réservations</a>
            <a href="../entretiens/index.php">Entretiens</a>
            <a href="../paiements/index.php">Paiements</a>
        </nav>
    </header>

    <main>
        <h2>Gestion des reservations</h2>
        <p>Liste des reservations de l'agence</p>

        <a href="create.php" class="btn">+ Ajouter un reservation</a>

        <?php if (isset($_GET['success']) && $_GET['success'] === 'suppression'): ?>
        <p class="success">La réservation a été supprimée avec succès.</p>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>id_reservation</th>
                    <th>nom et prenom</th>
                    <th>marque et immatriculation</th>
                    <th>date_emprunt</th>
                    <th>date_retour</th>
                    <th>Actions</th>

                </tr>
            </thead>

            <tbody>

                <?php if (count($reservations) > 0): ?>
                    
                    <?php foreach ($reservations as $reservation): ?>

                <tr>
                    <td><?= (int) $reservation['id_reservation'] ?></td>

                    <td>
                        <?= e($reservation['nom']) ?>
                        <?= e($reservation['prenom']) ?>
                    </td>

                    <td>
                        <?= e($reservation['marque']) ?>
                        <?= e($reservation['immatriculation']) ?>
                    </td>
                    
                    <td><?= e($reservation['date_emprunt']) ?></td>
                    <td><?= e($reservation['date_retour']) ?></td>


                    <td>
                        <a href="edit.php?id=<?= (int) $reservation['id_reservation'] ?>">Modifier</a>
                        <a href="delete.php?id=<?= (int) $reservation['id_reservation'] ?>"
   onclick="return confirm('Voulez-vous vraiment supprimer cette reservaion ?')">Supprimer</a>
                    </td>
                </tr>

                <?php endforeach; ?>
                
                <?php else: ?>

                    <tr>
                        <td colspan="6">Aucun réservation trouvée.</td>
                    <tr>

                <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
