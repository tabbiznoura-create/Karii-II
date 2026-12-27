<?php

require_once __DIR__ . '/../config/db.php';


try {
$pdo = db();

$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT * FROM client WHERE nom LIKE :nom";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    
    ':nom' => '%' . $recherche . '%'
]);

$clients = $stmt->fetchAll();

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
    <title>Kari - Gestion des clients</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Kari</h1>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="index.php">Clients</a>
            <a href="../vehicules/index.php">Voitures</a>
            <a href="../reservations/index.php">Réservations</a>
            <a href="../entretiens/index.php">Entretiens</a>
            <a href="../paiements/index.php">Paiements</a>

        </nav>
    </header>

    <main>
        <h2>Gestion des clients</h2>
        <p>Liste des clients de l'agence</p>

        <form method="GET">
    <input type="text" name="recherche" placeholder="Rechercher un client par nom" value="<?= e($recherche) ?>">
    <button type="submit">Rechercher</button>
</form>

        <a href="create.php" class="btn">+ Ajouter un client</a>

                <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'reservations'): ?>

                <p>Impossible de supprimer ce client : il possède des réservations.</p>

                <?php endif; ?>

                <?php if (isset($_GET['success']) && $_GET['success'] === 'suppression'): ?>

                <p>Le client a été supprimé avec succès.</p>

                <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($clients) > 0): ?>
                    
                    <?php foreach ($clients as $client): ?>



                <tr>
                    <td><?= (int) $client['id_client'] ?></td>
                    <td><?= e($client['nom']) ?></td>
                    <td><?= e($client['prenom']) ?></td>
                    <td><?= e((string) $client['telephone'])?></td>
                    <td><?= e((string) $client['email'])?></td>
                    <td>
                        <a href="edit.php?id=<?= (int) $client['id_client']?>">Modifier</a>
                        <a href="delete.php?id=<?= (int) $client['id_client']?>"
                        onclick="return confirm('Voulez-vous vraiment supprimer ce client ?')">Supprimer</a>
                    </td>
                </tr>

                <?php endforeach; ?>
                
                <?php else: ?>

                    <tr>
                        <td colspan="5">Aucun client trouvé.</td>
                </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
