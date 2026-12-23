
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
        </nav>
    </header>

    <main>
        <h2>Gestion des véhicules</h2>
        <p>Gérer les voitures de l'agence</p>

        <a href="create.php" class="btn">+ Ajouter un véhicule</a>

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
                <tr>
                    <td>12345-A-6</td>
                    <td>Dacia</td>
                    <td>Logan</td>
                    <td>250 DH</td>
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
