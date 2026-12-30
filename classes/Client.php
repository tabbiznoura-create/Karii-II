<?php
 class Client 
 {
    // les proprieties
    private $nom;
    private $prenom;
    
    // les constructeur
    public function __construct($nom, $prenom){
        $this->nom = $nom;
        $this->prenom = $prenom;
        
        }
        // methode nomComplet()
        public function nomComplet()
        {
            return $this->prenom . " " . $this->nom;
        }

}


?>