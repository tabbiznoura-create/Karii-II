<?php

class Vihecule {
    // 1.Les proprites
    private $immatriculation;
    private $marque;
    private $modele;
    private $prix_jour;


    // 2.Les constructeur

       public function __construct($immatriculation, $marque, $modele, $prix_jour)
    {
        this->setImmatriculation($immatriculation);
        this->setPrix_jour($Prix_jour);

        this->marque = $marque;
        this->modele = $modele;

    }

        public function setImmatriculation($immatriculation){

            // Validatio d'imatricuulation 
            if(!preg_match('/^[0-9]{5}-[A-Z]-[0-9]$/', $immatriculation)){
                throw new Exception('La matriculation est invalide.');
            }
            $this->immatriculation = $immatriculation;
        }

        public function setPrix_jour($prix_jour){

        // Validation f'immariculation
            if($prix_jour < 20000 || $prix_jour > 80000){
                throw new Exception ('Le prix doit etre entre 20 000 et 80 000 !');
            }
            $this->prix_jour = $prix_jour;
        }

    // 3.Les getters 
    public function getImmatriculation(){
        return $this->immatriculation;
    }
    public function getMarque(){
        return $this->marque;
    }
    public function getModele(){
        return $this->modele;
    }
    public function getPrix_jour(){
        return $this->prix_jour;
    }
}

?>