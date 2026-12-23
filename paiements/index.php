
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
                <tr>
                    <td>1</td>
                    <td>Réservation #1</td>
                    <td>500 DH</td>
                    <td>23/12/2026</td>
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
