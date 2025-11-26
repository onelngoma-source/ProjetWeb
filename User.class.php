<?php

/**
 * Classe représentant l'entité Utilisateur.
 * Elle gère la structure des données et la logique métier de l'utilisateur.
 */
class User {
    private $nom;
    private $email;
    private $password;
    public $erreurs = [];

    public function __construct($nom, $email, $password) {
        $this->nom = trim($nom);
        $this->email = trim($email);
        $this->password = $password; // Le mot de passe sera haché plus tard
    }

    /**
     * Valide les données de l'utilisateur.
     * @return bool Vrai si les données sont valides, Faux sinon.
     */
    public function isValid() {
        if (empty($this->nom) || strlen($this->nom) < 3) {
            $this->erreurs[] = "Le nom doit contenir au moins 3 caractères.";
        }
        
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        if (strlen($this->password) < 8) {
            $this->erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
        }

        return empty($this->erreurs);
    }
    
    /**
     * Simule l'enregistrement dans une base de données.
     */
    public function save() {
        if (!$this->isValid()) {
            return false;
        }

        // ⚠️ En situation réelle, on hacherait le mot de passe ici :
        // $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        // Simuler l'enregistrement (retourne vrai)
        return true; 
    }
}

?>