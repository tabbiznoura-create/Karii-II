<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];

// Récupérer l'immatriculation depuis l'URL
$immatriculation = $_GET['immatriculation'] ?? '';

if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
    redirect('index.php');
}

// Récupérer les informations de la voiture
$sql = "SELECT * FROM voiture
        WHERE immatriculation = :immatriculation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':immatriculation' => $immatriculation
]);

$voiture = $stmt->fetch();

// Vérifier si la voiture existe
if (!$voiture) {
    redirect('index.php');
}

// Garder les anciennes valeurs
$ancienne_immatriculation = $voiture['immatriculation'];
$marque = $voiture['marque'];
$modele = $voiture['modele'];
$prix_jour = $voiture['prix_jour'];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $prix_jour = trim($_POST['prix_jour'] ?? '');

    // Validation de l'immatriculation
    if (!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)) {
        $erreurs[] = "L'immatriculation est incorrecte.";
    } else {

        // Vérifier si l'immatriculation existe déjà sur une autre voiture
        $sql = "SELECT COUNT(*) FROM voiture
                WHERE immatriculation = :immatriculation
                AND immatriculation != :ancienne_immatriculation";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':ancienne_immatriculation' => $ancienne_immatriculation
        ]);

        if ($stmt->fetchColumn() > 0) {
            $erreurs[] = "Cette immatriculation existe déjà.";
        }
    }

    // Validation de la marque
    if (empty($marque)) {
        $erreurs[] = "La marque est obligatoire.";
    }

    // Validation du modèle
    if (empty($modele)) {
        $erreurs[] = "Le modèle est obligatoire.";
    }

    // Validation du prix
    $prix_valide = filter_var($prix_jour, FILTER_VALIDATE_INT, [
        'options' => [
            'min_range' => 20000,
            'max_range' => 80000
        ]
    ]);

    if ($prix_valide === false) {
        $erreurs[] = "Le prix doit être un entier entre 20000 et 80000 centimes.";
    }

    // Mise à jour de la voiture
    if (empty($erreurs)) {

        $sql = "UPDATE voiture
                SET immatriculation = :immatriculation,
                    marque = :marque,
                    modele = :modele,
                    prix_jour = :prix_jour
                WHERE immatriculation = :ancienne_immatriculation";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':marque' => $marque,
            ':modele' => $modele,
            ':prix_jour' => $prix_valide,
            ':ancienne_immatriculation' => $ancienne_immatriculation
        ]);

        redirect('index.php');
    }
}

?>

<h1>Modifier une voiture</h1>

<?php if (!empty($erreurs)): ?>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">

    <label>Immatriculation</label>
    <input type="text" name="immatriculation"
           value="<?= e($immatriculation) ?>" required>

    <label>Marque</label>
    <input type="text" name="marque"
           value="<?= e($marque) ?>" required>

    <label>Modèle</label>
    <input type="text" name="modele"
           value="<?= e($modele) ?>" required>

    <label>Prix par jour (centimes)</label>
    <input type="number" name="prix_jour"
           min="20000" max="80000" step="1"
           value="<?= e((string)$prix_jour) ?>" required>

    <button type="submit">Enregistrer les modifications</button>

</form>

<a href="index.php">Retour</a>