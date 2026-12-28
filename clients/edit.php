
<?php

require_once __DIR__ . '/../config/db.php';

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

$client = $stmt->fetch();

// Vérifier si le client existe
if (!$client) {
    redirect('index.php');
}

// Garder les anciennes valeurs
$nom = $client['nom'];
$prenom = $client['prenom'];
$telephone = $client['telephone'];
$email = $client['email'] ?? '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validation du nom
    if (strlen($nom) < 2 || strlen($nom) > 40) {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }

    // Validation du prénom
    if (strlen($prenom) < 2 || strlen($prenom) > 40) {
        $erreurs[] = "Le prénom doit contenir entre 2 et 40 caractères.";
    }

    // Validation du téléphone
    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $erreurs[] = "Le téléphone doit contenir 10 chiffres et commencer par 06.";
    }

    // Vérifier si le téléphone existe déjà chez un autre client
    if (empty($erreurs)) {

        $sql = "SELECT COUNT(*) FROM client
                WHERE telephone = :telephone
                AND id_client != :id_client";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':telephone' => $telephone,
            ':id_client' => $id_client
        ]);

        if ($stmt->fetchColumn() > 0) {
            $erreurs[] = "Ce numéro de téléphone existe déjà.";
        }
    }

    // Validation de l'email
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email est invalide.";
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
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email === '' ? null : $email,
            ':id_client' => $id_client
        ]);

        redirect('index.php');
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
