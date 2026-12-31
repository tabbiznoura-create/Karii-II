
<?php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Client.php';

$pdo = db();

$erreurs = [];

// Récupérer l'ID depuis l'URL
$id_client = $_GET['id'] ?? '';

if (!filter_var($id_client, FILTER_VALIDATE_INT) || $id_client <= 0) {
    redirect('index.php');
}

// Récupérer les informations du client
$sql = "SELECT * FROM client WHERE id_client = :id_client";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_client' => $id_client
]);

$row = $stmt->fetch();

// Vérifier si le client existe
if (!$row) {
    redirect('index.php');
}

// Transformer les données en objet Client
$client = new Client(
        $row['id_client'],
        $row['nom'],
        $row['prenom'],
        $row['telephone'],
        $row['email']
);

// Garder les anciennes valeurs
$nom = $client->getNom();
$prenom = $client->getPrenom();
$telephone = $client->getTelephone();
$email = $client->getEmail() ?? '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    try {
        // la creation d'un objet avec les nouvelles informations
        $clientModifie = new Client(
            $id_client,
            $nom,
            $prenom,
            $telephone,
            $email
        );
        // la virification est ce que le telephoe est unique 
        $sql = "SELECT COUNT(*) FROM client 
            WHERE telephone = :telephone
            AND id_client != :id_client";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':telephone' => $clientModifie->getTelephone(),
            ':id_client' => $id_client
        ]);
        
        if ($stmt->fetchColumn() > 0) {
            $erreurs[] = "Ce numéro de téléphone existe déjà.";
        }

        
        
        // Mise à jour du client
        if (empty($erreurs)) {
            
            $sql = "UPDATE client
                SET nom = :nom,
                    prenom = :prenom,
                    telephone = :telephone,
                    email = :email
                WHERE id_client = :id_client";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nom' => $clientModifie->getNom(),
    ':prenom' => $clientModifie->getPrenom(),
    ':telephone' => $clientModifie->getTelephone(),
    ':email' => $clientModifie->getEmail(),
    ':id_client' => $id_client
    ]);
    
    redirect('index.php');
    }
    } catch (Exception $e) {
        $erreurs[] = $e->getMessage();
    }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un client</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <header>
        <h1>Kari</h1>
    </header>

    <main>
        <h2>Modifier un client</h2>

        <?php if (!empty($erreurs)): ?>
            <ul>
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST">

            <label>Nom</label>
            <input type="text" name="nom" value="<?= e($nom) ?>" required>

            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= e($prenom) ?>" required>

            <label>Téléphone</label>
            <input type="text" name="telephone" value="<?= e($telephone) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= e($email) ?>">

            <button type="submit">Enregistrer les modifications</button>

        </form>

        <a href="index.php">Retour</a>
    </main>

</body>
</html>
