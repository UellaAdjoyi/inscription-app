<?php

class User {
    private $conn;
    private $table = 'users';

    public $id;
    public $nom;
    public $prenom;
    public $email;
    public $telephone;
    public $date_naissance;
    public $mot_de_passe;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Créer un nouvel utilisateur
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (nom, prenom, email, telephone, date_naissance, mot_de_passe) 
                  VALUES (:nom, :prenom, :email, :telephone, :date_naissance, :mot_de_passe)";

        $stmt = $this->conn->prepare($query);

        // Nettoyage des données
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->telephone = htmlspecialchars(strip_tags($this->telephone));
        $this->date_naissance = htmlspecialchars(strip_tags($this->date_naissance));

        // Hash du mot de passe
        $hashed_password = password_hash($this->mot_de_passe, PASSWORD_BCRYPT);

        // Liaison des paramètres
        $stmt->bindParam(':nom', $this->nom);
        $stmt->bindParam(':prenom', $this->prenom);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':telephone', $this->telephone);
        $stmt->bindParam(':date_naissance', $this->date_naissance);
        $stmt->bindParam(':mot_de_passe', $hashed_password);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Vérifier si l'email existe déjà
    public function emailExists() {
        $query = "SELECT id, nom, prenom, email FROM " . $this->table . " WHERE email = :email LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return true;
        }

        return false;
    }

    // Récupérer tous les utilisateurs
    public function getAll() {
        $query = "SELECT id, nom, prenom, email, telephone, date_naissance, created_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Valider les données
    public function validate() {
        $errors = [];

        if (empty($this->nom)) {
            $errors[] = "Le nom est requis";
        }

        if (empty($this->prenom)) {
            $errors[] = "Le prénom est requis";
        }

        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email invalide";
        }

        if (empty($this->mot_de_passe) || strlen($this->mot_de_passe) < 6) {
            $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
        }

        if (!empty($this->telephone) && !preg_match('/^[0-9]{10}$/', $this->telephone)) {
            $errors[] = "Numéro de téléphone invalide (10 chiffres requis)";
        }

        return $errors;
    }
}
?>