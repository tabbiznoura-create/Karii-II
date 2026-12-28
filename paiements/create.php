<?php

require_once __DIR__ . '/../config/db.php';

$pdo = db();

$erreurs = [];


$montant = '';
$mode_paiement = '';
$id_reservation = '';
$date_paiement = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $montant = trim($_POST['montant'] ?? '');
    $mode_paiement = trim($_POST['mode_paiement'] ?? '');
    $id_reservation = trim($_POST['id_reservation'] ?? '');
    $date_paiement = trim($_POST['date_paiement'] ?? '');


    // Validation du montant
    $montant_valide = filter_var(
        $montant,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 1
            ]
        ]
    );
    
    if($montant_valide === false) {
        $erreurs[] = "Le montant doit être un nombre entier positif en centimes.";
        } 

    // Validation de id_reservation
    $id_valide = filter_var($id_reservation, FILTER_VALIDATE_INT);
    
    if ($id_valide === false || $id_valide < 1) {
        $erreurs[] = "Indentifiant de reservation invalide.";
        }

        // Validation de mode_paiement
        if (!in_array($mode_paiement, ['especes', 'carte', 'virement'], true)) {
            $erreurs[] = "Mode de paiement invalide.";
        }
        
        // Validation de date_paiement
        if (empty($date_paiement)) {
            $erreurs[] = "La date de paiement est obligatoire.";
        }

    //Vérifier la réservation et calculer le reste
    if (empty($erreurs)) {

        $sql = "SELECT prix_jour * DATEDIFF(date_retour, date_emprunt) AS prix_total
                FROM reservation
                WHERE id_reservation = :id_reservation";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id_reservation' => $id_valide
        ]);

        $reservation = $stmt->fetch();

        if (!$reservation) {
            $erreurs[] = "Cette réservation n'existe pas.";
        } else {

            $prix_total = $reservation['prix_total'];

            // Calculer le total déjà payé
            $sql = "SELECT COALESCE(SUM(montant), 0) AS total_paye
                    FROM paiement
                    WHERE id_reservation = :id_reservation";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id_reservation' => $id_valide
            ]);

            $paiement = $stmt->fetch();

            $total_paye = $paiement['total_paye'];

            // Calculer le reste
            $reste = $prix_total - $total_paye;

            // Vérifier le montant
            if ($montant_valide > $reste) {
                $erreurs[] = "Le montant dépasse le reste à payer.";
            }
        }
    }

    // 7. Ajouter le paiement
    if (empty($erreurs)) {

        $sql = "INSERT INTO paiement
                (montant, mode_paiement, id_reservation, date_paiement)
                VALUES
                (:montant, :mode_paiement, :id_reservation, :date_paiement)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':montant' => $montant_valide,
            ':mode_paiement' => $mode_paiement,
            ':id_reservation' => $id_valide,
            ':date_paiement' => $date_paiement
        ]);

        redirect('../paiements/index.php');
    }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une paiement</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Ajouter une paiement</h1>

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

            <label>Montant</label>
            <input type="text" name="montant" value="<?= e($montant) ?>" >
            
            <label>Mode_paiement</label>
            <select name="mode_paiement">
                <option value="especes" <?= $mode_paiement === 'especes' ? 'selected' : '' ?>>Espèces</option>
                <option value="carte" <?= $mode_paiement === 'carte' ? 'selected' : '' ?>>Carte</option>
                <option value="virement" <?= $mode_paiement === 'virement' ? 'selected' : '' ?>>Virement</option>
            </select> 

            <label>id_reservation</label>
            <input type="text" name="id_reservation" value="<?= e($id_reservation) ?>" >
            
            <label>Date_paiement</label>
            <input type="Date" name="date_paiement" value="<?= e($date_paiement) ?>" >
            
            <button type="submit">Ajouter</button>

    </form>        

        <a href="index.php">Retour à la liste</a>
        
</body>
</html>