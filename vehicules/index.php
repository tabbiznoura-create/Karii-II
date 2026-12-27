<?php 

require_once __DIR__ . '/../config/db.php';


try{
$pdo = db();

$sql = "SELECT immatriculation, marque, modele, prix_jour FROM voiture ORDER BY immatriculation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$voitures = $stmt->fetchAll();
}  catch (PDOException $e) {

    $erreur = "Une erreur est survenue. Veuillez réessayer.";
    $voitures = [];

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kari - Gestion des véhicules</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Kari</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="../clients/index.php">Clients</a>
            <a href="index.php">Voitures</a>
            <a href="../reservations/index.php">Réservations</a>
            <a href="../entretiens/index.php">Entretiens</a>
            <a href="../paiements/index.php">Paiements</a>
        </nav>
    </header>

    <main>
        <h2>Gestion des véhicules</h2>
        <p>Gérer les voitures de l'agence</p>

        <a href="create.php" class="btn">+ Ajouter un véhicule</a>

                <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'reservations'): ?>

                <p>Impossible de supprimer ce vihécule : il possède des réservations.</p>

                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] === 'suppression'): ?>

                    <p>La vihécule a été supprimé avec succès.</p>

                <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Immatriculation</th>
                    <th>Marque</th>
                    <th>Modèle</th>
                    <th>Prix / jour</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($voitures) > 0): ?>

                    <?php foreach ($voitures as $voiture): ?>

                
                <tr>
                    <td><?= e($voiture['immatriculation']) ?></td>
                    <td><?= e($voiture['marque']) ?></td>
                    <td><?= e($voiture['modele']) ?></td>
                    <td><?= e($voiture['prix_jour']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($voiture['immatriculation']) ?>">Modifier</a>
                        <a href="delete.php?id=<?= urlencode($voiture['immatriculation']) ?>"
                        onclick="return confirm('Voulez-vous vraiment supprimer ce voiture ?')">Supprimer</a>
                    </td>
                </tr>

                <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">Aucun voiture trouvé.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
