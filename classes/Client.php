<?php

class Client
{
    // 1.lesproprietes

    private $id;
    private $nom;
    private $prenom;
    private $telephone;
    private $email;

    // 2.le constructeur
    public function __construct($id, $nom, $prenom, $telephone, $email = null)

    {
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setTelephone($telephone);

        $this->id = $id;
        $this->email = $email;
    }


        public function setNom($nom){
            
            // Validation du nom 

            $nom = trim($nom);
            
            if(strlen($nom) < 2 || strlen($nom) > 40) {
                throw new Exception("Le nom doit etre entre 2 et 40 caractères.");
                }

            $this->nom = $nom;
        }

        public function setPrenom($prenom){
         $prenom = trim($prenom);

        if (strlen($prenom) < 2 || strlen($prenom) > 40) {
        throw new Exception("Le prénom doit être entre 2 et 40 caractères.");
        }

    $this->prenom = $prenom;
}

        public function setTelephone($telephone){
        
            // Validation du telephone 
            if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
                throw new Exception("Le numéro de telephone est invalide.");
                }

            $this->telephone = $telephone;
        }

        // Ajouter un client dans la base de données
        public function ajouter(PDO $pdo): void 
        {

        $sql = "INSERT INTO client (nom, prenom, telephone,, email)
                VALUES (:nom, :prenom; :telephone, :email)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':nom' => $this->nom,
            ':prenom' => $this->prenom,
            ':telephone' => $tis->telephone,
            ':email' => $this->email 
        ]);
        $this->id = $pdo->lastInsertId();
    }



    // 3.les Gatters
    public function getId()
    {
    return $this->id;
    }

    public function getNom(){
    return $this->nom;
    }

    public function getPrenom(){
    return $this->prenom;
    }

    public function getTelephone(){
    return $this->telephone;
    }

    public function getEmail(){
    return $this->email;
    }
}

?>