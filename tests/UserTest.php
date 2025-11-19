<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/User.php';

class UserTest extends TestCase {
    private $db;
    private $user;

    protected function setUp(): void {
        // Configuration de la connexion de test
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    protected function tearDown(): void {
        // Nettoyage après chaque test
        $query = "DELETE FROM users WHERE email LIKE '%test%'";
        $this->db->exec($query);
    }

    public function testValidationWithValidData() {
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test@example.com";
        $this->user->mot_de_passe = "password123";
        $this->user->telephone = "0601020304";

        $errors = $this->user->validate();
        
        $this->assertEmpty($errors, "La validation devrait réussir avec des données valides");
    }

    public function testValidationWithEmptyNom() {
        $this->user->nom = "";
        $this->user->prenom = "User";
        $this->user->email = "test@example.com";
        $this->user->mot_de_passe = "password123";

        $errors = $this->user->validate();
        
        $this->assertNotEmpty($errors, "La validation devrait échouer avec un nom vide");
        $this->assertContains("Le nom est requis", $errors);
    }

    public function testValidationWithInvalidEmail() {
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "invalid-email";
        $this->user->mot_de_passe = "password123";

        $errors = $this->user->validate();
        
        $this->assertNotEmpty($errors, "La validation devrait échouer avec un email invalide");
        $this->assertContains("Email invalide", $errors);
    }

    public function testValidationWithShortPassword() {
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test@example.com";
        $this->user->mot_de_passe = "12345";

        $errors = $this->user->validate();
        
        $this->assertNotEmpty($errors, "La validation devrait échouer avec un mot de passe trop court");
        $this->assertContains("Le mot de passe doit contenir au moins 6 caractères", $errors);
    }

    public function testValidationWithInvalidTelephone() {
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test@example.com";
        $this->user->mot_de_passe = "password123";
        $this->user->telephone = "123"; // Trop court

        $errors = $this->user->validate();
        
        $this->assertNotEmpty($errors, "La validation devrait échouer avec un téléphone invalide");
        $this->assertContains("Numéro de téléphone invalide (10 chiffres requis)", $errors);
    }

    public function testCreateUser() {
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test.create@example.com";
        $this->user->mot_de_passe = "password123";
        $this->user->telephone = "0601020304";
        $this->user->date_naissance = "1995-01-01";

        $result = $this->user->create();
        
        $this->assertTrue($result, "La création de l'utilisateur devrait réussir");
    }

    public function testEmailExists() {
        // Créer un utilisateur
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test.exists@example.com";
        $this->user->mot_de_passe = "password123";
        $this->user->create();

        // Vérifier que l'email existe
        $this->user->email = "test.exists@example.com";
        $exists = $this->user->emailExists();
        
        $this->assertTrue($exists, "L'email devrait exister dans la base de données");
    }

    public function testEmailNotExists() {
        $this->user->email = "nonexistent@example.com";
        $exists = $this->user->emailExists();
        
        $this->assertFalse($exists, "L'email ne devrait pas exister dans la base de données");
    }

    public function testGetAllUsers() {
        // Créer quelques utilisateurs de test
        for ($i = 1; $i <= 3; $i++) {
            $user = new User($this->db);
            $user->nom = "Test" . $i;
            $user->prenom = "User" . $i;
            $user->email = "test" . $i . "@example.com";
            $user->mot_de_passe = "password123";
            $user->create();
        }

        // Récupérer tous les utilisateurs
        $users = $this->user->getAll();
        
        $this->assertIsArray($users, "getAll devrait retourner un tableau");
        $this->assertGreaterThanOrEqual(3, count($users), "Il devrait y avoir au moins 3 utilisateurs");
    }

    public function testPasswordIsHashed() {
        $plainPassword = "password123";
        
        $this->user->nom = "Test";
        $this->user->prenom = "User";
        $this->user->email = "test.hash@example.com";
        $this->user->mot_de_passe = $plainPassword;
        $this->user->create();

        // Récupérer le mot de passe depuis la BD
        $query = "SELECT mot_de_passe FROM users WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $this->user->email);
        $stmt->execute();
        $row = $stmt->fetch();

        $this->assertNotEquals($plainPassword, $row['mot_de_passe'], 
            "Le mot de passe devrait être hashé dans la base de données");
        
        $this->assertTrue(password_verify($plainPassword, $row['mot_de_passe']), 
            "Le mot de passe hashé devrait correspondre au mot de passe original");
    }
}
?>