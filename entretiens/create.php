
<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];

$immatriculation = '';
$date_prévue = '';
$date_realisation = '';
$cout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $date_prévue = trim($_POST['date_prévue'] ?? '');
    $date_realisation = trim($_POST['date_realisation'] ?? '');
    $cout = trim($_POST['cout'] ?? '');

    // 1. Validation d'immatriculation

    if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {

        $erreurs[] = "L'immatriculation est incorrecte.";

    } else {

        // Vérifier si le véhicule existe

        $sql = "SELECT COUNT(*) FROM voiture
                WHERE immatriculation = :immatriculation";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation
        ]);

        if ($stmt->fetchColumn() == 0) {
            $erreurs[] = "Ce véhicule n'existe pas.";
        }
    }

    //  Validation de date prévue

    if (empty($date_prévue)) {
        $erreurs[] = "La date prévue est obligatoire.";
    }

    //  Validation de date réalisation

    if (!empty($date_realisation) && $date_realisation < $date_prévue) {
        $erreurs[] = "La date de réalisation doit être supérieure ou égale à la date prévue.";
    }   

    //  Validation du coût

    if ($cout === '' || !is_numeric($cout) || $cout < 0) {

        $erreurs[] = "Le coût doit être un nombre positif ou égal à zéro.";

    }

    // Ajouter l'entretien

    if (empty($erreurs)) {

        $sql = "INSERT INTO entretien
                (immatriculation, date_prévue, date_realisation, cout)
                VALUES
                (:immatriculation, :date_prévue, :date_realisation, :cout)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':date_prévue' => $date_prévue,
            ':date_realisation' => $date_realisation !== '' ? $date_realisation : null,
            ':cout' => $cout
        ]);

        redirect('../entretiens/index.php');
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un entretien</title>
    <link rel="stylesheet" href="../css/style.css" >
</head>
<body>
    <h1>Ajouter un entretien</h1>
    
    <?php if (!empty($erreurs)): ?>
        <div class ="errors">
            <ul>
                <?php foreach($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php endif; ?>

    <form method="POST">
        <label>Immatriculation</label>
        <input type="text" name="immatriculation" value="<?= e($immatriculation)?>">

        <label>Date prévue</label>
        <input type="date" name="date_prévue" value="<?= e($date_prévue) ?>" required>

        <label>Date de realisation</label>
        <input type="date" name="date_realisation" value="<?= e($date_realisation) ?>">


        <label>Coût</label>
        <input type="number" name="cout" min="0"  step="0.01" value="<?= e($cout) ?>" required>

        <button type="submit">Ajouter</button>

        </form>

        <a href="index.php">Retour à la liste</a>
</body>
</html>
