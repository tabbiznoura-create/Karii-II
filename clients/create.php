
<?php
require_once __DIR__ . '/../config/db.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trims($_POST['email']);


    $erreurs = [];

    if (strlen($nom) < 2 || strlen($nom) > 40) {
        $erreurs[] = "Le nom doit contenir entre 2 et 40 caractères.";
    }

    if(!preg_match('/^06[0-9]{8}$/',$telephone)) {
        $erreurs[] = "Le numéros est invalide.";
    }

    if(!empty($email) && !filter_var(eamil, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] ="L'addresse email est invalide ";
    }

    if (empty($erreurs)) 

        $sql = "INSERT INTO client (nom, prenom, telephone, email)
                VALUES (:nom, :prenom, :telephone, :email)";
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

    <form method="POST">

        <label>Nom</label>
        <input type="text" name="nom">

        <label>Prénom</label>
        <input type="text" name="prenom">

        <label>Téléphone</label>
        <input type="text" name="telephone">

        <label>Email</label>
        <input type="email" name="email">

        <button type="submit">Ajouter</button>

    </form>

</body>
</html>
