<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];

// Récupérer l'ID depuis l'URL
$id_reservation = $_GET['id'] ?? '';

$id_valide = filter_var($id_reservation, FILTER_VALIDATE_INT);

if ($id_valide === false || $id_valide <= 0) {
    redirect('index.php');
}

// Récupérer les informations de la réservation
$sql = "SELECT * FROM reservation
        WHERE id_reservation = :id_reservation";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id_reservation' => $id_reservation
]);

$reservation = $stmt->fetch();

// Vérifier si la réservation existe
if (!$reservation) {
    redirect('index.php');
}

// Garder les anciennes valeurs
$date_emprunt = $reservation['date_emprunt'];
$date_retour = $reservation['date_retour'];
$id_client = $reservation['id_client'];
$immatriculation = $reservation['immatriculation'];
$prix_jour = $reservation['prix_jour'];
$caution = $reservation['caution'];
$status = $reservation['status'];

// Récupérer les clients pour le select
$sql = "SELECT id_client, nom, prenom FROM client ORDER BY nom";

$stmt = $pdo->query($sql);

$clients = $stmt->fetchAll();

// Récupérer les voitures pour le select
$sql = "SELECT immatriculation, marque, modele FROM voiture ORDER BY marque";

$stmt = $pdo->query($sql);

$voitures = $stmt->fetchAll();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $date_emprunt = trim($_POST['date_emprunt'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $id_client = trim($_POST['id_client'] ?? '');
    $immatriculation = trim($_POST['immatriculation'] ?? '');
    $prix_jour = trim($_POST['prix_jour'] ?? '');
    $caution = trim($_POST['caution'] ?? '');
    $status = trim($_POST['status'] ?? '');

    // Validation du client
    $sql = "SELECT COUNT(*) FROM client WHERE id_client = :id_client";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id_client' => $id_client
    ]);

    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "Le client sélectionné n'existe pas.";
    }

    // Validation de la voiture
    $sql = "SELECT COUNT(*) FROM voiture
            WHERE immatriculation = :immatriculation";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':immatriculation' => $immatriculation
    ]);

    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "Le véhicule sélectionné n'existe pas.";
    }

    // Validation des dates
    if (empty($date_emprunt) || empty($date_retour)) {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($date_retour <= $date_emprunt) {
        $erreurs[] = "La date de retour doit être après la date d'emprunt.";
    }

    // Validation du prix par jour
    $prix_valide = filter_var($prix_jour, FILTER_VALIDATE_FLOAT);

    if ($prix_valide === false || $prix_valide < 200 || $prix_valide > 800) {
        $erreurs[] = "Le prix par jour doit être entre 200 et 800 DH.";
    }

    // Validation de la caution
    $caution_valide = filter_var($caution, FILTER_VALIDATE_FLOAT);

    if ($caution_valide === false || $caution_valide < 0 || $caution_valide > 5000) {
        $erreurs[] = "La caution doit être entre 0 et 5000 DH.";
    }

    // Validation du statut
    $statuts_valides = [
        'en_attente',
        'confirmee',
        'en_cours',
        'terminee',
        'annulee'
    ];

    if (!in_array($status, $statuts_valides, true)) {
        $erreurs[] = "Le statut est invalide.";
    }

    // Vérifier si la voiture est déjà réservée pendant cette période
    if (empty($erreurs)) {

        $sql = "SELECT COUNT(*) FROM reservation
                WHERE immatriculation = :immatriculation
                AND id_reservation != :id_reservation
                AND status != 'annulee'
                AND date_emprunt < :date_retour
                AND date_retour > :date_emprunt";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':id_reservation' => $id_reservation,
            ':date_emprunt' => $date_emprunt,
            ':date_retour' => $date_retour
        ]);

        if ($stmt->fetchColumn() > 0) {
            $erreurs[] = "Cette voiture est déjà réservée pendant cette période.";
        }
    }

    // Mise à jour de la réservation
    if (empty($erreurs)) {

        $sql = "UPDATE reservation
                SET date_emprunt = :date_emprunt,
                    date_retour = :date_retour,
                    id_client = :id_client,
                    immatriculation = :immatriculation,
                    prix_jour = :prix_jour,
                    caution = :caution,
                    status = :status
                WHERE id_reservation = :id_reservation";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':date_emprunt' => $date_emprunt,
            ':date_retour' => $date_retour,
            ':id_client' => $id_client,
            ':immatriculation' => $immatriculation,
            ':prix_jour' => $prix_valide,
            ':caution' => $caution_valide,
            ':status' => $status,
            ':id_reservation' => $id_reservation
        ]);

        redirect('index.php');
    }
}

?>

<h1>Modifier une réservation</h1>

<?php if (!empty($erreurs)): ?>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">

    <label>Client</label>
    <select name="id_client" required>
        <?php foreach ($clients as $client): ?>
            <option value="<?= e((string)$client['id_client']) ?>"
                <?= $id_client == $client['id_client'] ? 'selected' : '' ?>>
                <?= e($client['nom'] . ' ' . $client['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Voiture</label>
    <select name="immatriculation" required>
        <?php foreach ($voitures as $voiture): ?>
            <option value="<?= e($voiture['immatriculation']) ?>"
                <?= $immatriculation === $voiture['immatriculation'] ? 'selected' : '' ?>>
                <?= e($voiture['marque'] . ' ' . $voiture['modele'] . ' - ' . $voiture['immatriculation']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date d'emprunt</label>
    <input type="date" name="date_emprunt"
           value="<?= e($date_emprunt) ?>" required>

    <label>Date de retour</label>
    <input type="date" name="date_retour"
           value="<?= e($date_retour) ?>" required>

    <label>Prix par jour (DH)</label>
    <input type="number" name="prix_jour" min="200" max="800"
           step="0.01" value="<?= e((string)$prix_jour) ?>" required>

    <label>Caution (DH)</label>
    <input type="number" name="caution" min="0" max="5000"
           step="0.01" value="<?= e((string)$caution) ?>" required>

    <label>Statut</label>
    <select name="status" required>
        <?php foreach (['en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee'] as $statut): ?>
            <option value="<?= e($statut) ?>"
                <?= $status === $statut ? 'selected' : '' ?>>
                <?= e($statut) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Enregistrer les modifications</button>

</form>

<a href="index.php">Retour</a>