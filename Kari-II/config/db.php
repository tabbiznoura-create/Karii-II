
<?php

// Fonction pour établir et récupérer la connexion à la base de données
function db(): PDO
{
    // Conserve la connexion entre les différents appels de la fonction
    static $pdo = null;

    // Vérifie si une connexion n'existe pas encore
    if ($pdo === null) {

        // Informations de connexion à MySQL
        $host = 'localhost';
        $dbname = 'kari';
        $username = 'root';
        $password = '';

        try {
            // Création d'une nouvelle connexion avec PDO
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            // Configure PDO pour déclencher une exception en cas d'erreur
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {

            // Affiche un message générique sans révéler les détails techniques
            die("Une erreur est survenue lors de la connexion à la base de données.");
        }
    }

    // Retourne l'objet PDO pour l'utiliser dans les autres pages
    return $pdo;
}


// Fonction pour rediriger l'utilisateur vers une autre page
function redirect(string $url): void
{
    // Envoie une instruction de redirection au navigateur
    header("Location: $url");

    // Arrête l'exécution du script après la redirection
    exit;
}


// Fonction pour sécuriser les données avant leur affichage dans HTML
function e(string $value): string
{
    // Convertit les caractères spéciaux pour éviter l'exécution de code HTML ou JavaScript
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
