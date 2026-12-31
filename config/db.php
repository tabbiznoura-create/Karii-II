
<?php

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {

        $host = '127.0.0.1';
        $port = '3306';
        $dbname = 'kari';
        $username = 'kari_app';
        $password = 'KariApp2026!';

        try {

            $pdo = new PDO(

                // $dsn:
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {

            error_log($e->getMessage());

            die("Une erreur est survenue. Veuillez réessayer plus tard.");
        }
    }

    return $pdo;
}


function redirect(string $url): void
{
    header("Location: $url");
    exit;
}


function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
