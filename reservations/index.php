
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
            <a href="../clients/index.php">Clients</a>
            <a href="../vehicules/index.php">Voitures</a>
            <a href="index.php">Réservations</a>
        </nav>
    </header>

    <main>
        <h2>Gestion des réservations</h2>
        <p>Gérer les réservations et les locations</p>

        <a href="create.php" class="btn">+ Nouvelle réservation</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Véhicule</th>
                    <th>Date début</th>
                    <th>Date retour</th>
                    <th>Prix / jour</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Ahmed Alami</td>
                    <td>12345-A-6</td>
                    <td>25/12/2026</td>
                    <td>28/12/2026</td>
                    <td>250 DH</td>
                    <td>Confirmée</td>
                    <td>
                        <a href="edit.php?id=1">Modifier</a>
                        <a href="delete.php?id=1">Supprimer</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>

</body>
</html>
