<?php
require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];

$immatriculation = '';
$marque = '';
$modele = '';
$prix_jour = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$immatriculation = trim($_POST['immatriculation'] ?? '');
$marque = trim($_POST['marque'] ?? '');
$modele = trim($_POST['modele'] ?? '');
$prix_jour = trim($_POST['prix_jour'] ?? '');

// Validation d'immatriculation 
if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/',$immatriculation)) {
    $erreurs[] = "l'immatriculation est incorrect.";
}


$prix_valide = filter_var(
    $prix_jour,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 20000,
            'max_range' => 80000
        ]
    ]
);

if($prix_valide === false) {
    $erreurs[] = "Le prix doit etre entre 20 000 et 80 000 centimes.";
}


$sql = "SELECT COUNT(*) FROM voiture WHERE immatriculation = :immatriculation";

$stmt = $pdo->prepare($sql);

$stmt->execute ([
    ':immatriculation' => $immatriculation
]);

$existe = $stmt->fetchColumn();

if ($existe > 0) {
    $erreurs[] = "Cette immatriculation existe déjà.";
}


// Ajouter le vhécule
if (empty($erreurs)) {

    $sql = "INSERT INTO voiture (immatriculation, marque, modele, prix_jour)
            Values(:immatriculation, :marque, :modele, :prix_jour)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':marque' => $marque,
            ':modele' => $modele,
            ':prix_jour' => $prix_valide
        ]);
        redirect('../vehicules/index.php');
        }
    }

        ?>

        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Ajouter une vihécule</title>
            <link rel="stylesheet" href="../css/style.css">
        </head>
        <body>

        <h1>Ajouter une vihécule</h1>

        <?php if (!empty($erreurs)): ?>
            <div class="errors">
                <ul>
                    <?php foreach($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php endif; ?>

    <form method="POST">

            <label>Immatriculation</label>
            <input type="text" name="immatriculation" value="<?= e($immatriculation) ?>" >
            
            <label>Marque</label>
            <input type="text" name="marque" value="<?= e($marque) ?>" >
            
            <label>Modele</label>
            <input type="text" name="modele" value="<?= e($modele) ?>" >
            
            <label>Prix_jour</label>
            <input type="Number" name="prix_jour" value="<?= e($prix_jour) ?>" >
            
            <button type="submit">Ajouter</button>

    </form>


</body>
</html>