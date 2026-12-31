<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Client.php';

$pdo = db();

$erreurs = [];

$nom = '';
$prenom = '';
$telephone = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');


try{

// Création de l'objet Client
$client = new Client(
    null,
    $nom,
    $prenom,
    $telephone,
    $email
);

    // Ajouter le client
    $client->ajouter($pdo);
    
    redirect('../clients/index.php');  
                 
    } catch (Exception $e){
        $erreurs[] = $e->getMessage();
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
