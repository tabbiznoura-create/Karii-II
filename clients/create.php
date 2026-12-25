<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];

$nom = '';
$prenom = '';
$telephone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);


    // Validation du nom
    if (strlen($nom) < 2 || strlen($nom) > 40) {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }

    // Validation du prénom
    if(strlen ($prenom) < 2|| strlen($prenom) > 40) {
        $erreur[] = "le prénom doit contenir entre 2 et 40 caractères.";
    }


    if(!preg_match('/^06[0-9]{8}$/',$telephone)) {
        $erreurs[] = "Le numéros est invalide.";
    }

    if(!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] ="L'addresse email est invalide ";
    }

    // Ajouter le client
    if (empty($erreurs))  {

        $sql = "INSERT INTO client (nom, prenom, telephone, email)
                VALUES (:nom, :prenom, :telephone, :email)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':telephone' => $telephone,
                    ':email' => $email !== '' ? $email : null
                ]);
                    redirect('../clients/index.php');
            }
        }                
              ?>

        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Ajouter un client</title>
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>

            <h1>Ajouter un client</h1>

              <?php if (!empty($erreurs)):?>
                <div class="errors">
                    <ul>
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?= e($erreur) ?></li>
                            <?php endforeach; ?>
                    </ul>
                 </div>
                 <?php endif; ?>

    <form method="POST">

        <label>Nom</label>
        <input type="text" name="nom" value="<?= e($nom) ?>">

        <label>Prénom</label>
        <input type="text" name="prenom" value="<?= e($prenom) ?>">

        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= e($telephone) ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>">

        <button type="submit">Ajouter</button>

    </form>

</body>
</html>
