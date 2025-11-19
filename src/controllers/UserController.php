<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];

        switch($method) {
            case 'POST':
                $this->createUser();
                break;
            case 'GET':
                $this->getAllUsers();
                break;
            default:
                $this->sendResponse(405, ['message' => 'Méthode non autorisée']);
                break;
        }
    }

    private function createUser() {
        try {
            // Récupération des données
            $data = json_decode(file_get_contents("php://input"));

            if (!$data) {
                $this->sendResponse(400, ['message' => 'Données invalides']);
                return;
            }

            // Assignation des valeurs
            $this->user->nom = $data->nom ?? '';
            $this->user->prenom = $data->prenom ?? '';
            $this->user->email = $data->email ?? '';
            $this->user->telephone = $data->telephone ?? '';
            $this->user->date_naissance = $data->date_naissance ?? '';
            $this->user->mot_de_passe = $data->mot_de_passe ?? '';

            // Validation
            $errors = $this->user->validate();
            if (!empty($errors)) {
                $this->sendResponse(400, [
                    'message' => 'Erreur de validation',
                    'errors' => $errors
                ]);
                return;
            }

            // Vérifier si l'email existe
            if ($this->user->emailExists()) {
                $this->sendResponse(409, [
                    'message' => 'Cet email est déjà utilisé'
                ]);
                return;
            }

            // Créer l'utilisateur
            if ($this->user->create()) {
                $this->sendResponse(201, [
                    'message' => 'Utilisateur créé avec succès',
                    'data' => [
                        'nom' => $this->user->nom,
                        'prenom' => $this->user->prenom,
                        'email' => $this->user->email
                    ]
                ]);
            } else {
                $this->sendResponse(500, [
                    'message' => 'Erreur lors de la création de l\'utilisateur'
                ]);
            }

        } catch (Exception $e) {
            error_log($e->getMessage());
            $this->sendResponse(500, [
                'message' => 'Erreur serveur'
            ]);
        }
    }

    private function getAllUsers() {
        try {
            $users = $this->user->getAll();
            $this->sendResponse(200, [
                'message' => 'Utilisateurs récupérés avec succès',
                'data' => $users,
                'count' => count($users)
            ]);
        } catch (Exception $e) {
            error_log($e->getMessage());
            $this->sendResponse(500, [
                'message' => 'Erreur lors de la récupération des utilisateurs'
            ]);
        }
    }

    private function sendResponse($code, $data) {
        http_response_code($code);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}

// Exécution
$controller = new UserController();
$controller->handleRequest();
?>