<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function register(): void
    {
        $errors = [];
        $old = ['nom' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['password'] ?? '';
            $old = ['nom' => $nom, 'email' => $email];
            if ($nom === '') {
                $errors[] = 'Le nom est obligatoire.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Adresse email invalide.';
            }
            if (strlen($pwd) < 6) {
                $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
            }
            if (!$errors && $this->users->findByEmail($email)) {
                $errors[] = 'Cet email est déjà utilisé.';
            }
            if (!$errors) {
                $this->users->create($nom, $email, password_hash($pwd, PASSWORD_DEFAULT));
                $_SESSION['message'] = ['success' => 'Compte créé, vous pouvez vous connecter.'];
                $this->redirect('index.php?c=Auth&a=login');
            }
        }
        $this->render('auth/register', ['errors' => $errors, 'old' => $old]);
    }

    public function login(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['password'] ?? '';
            $user = $this->users->findByEmail($email);
            if ($user && password_verify($pwd, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['message'] = ['success' => 'Bienvenue ' . $user['nom'] . ' !'];
                $this->redirect('index.php?c=Espace&a=index');
            }
            $error = 'Email ou mot de passe incorrect.';
        }
        $this->render('auth/login', ['error' => $error]);
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $_SESSION['message'] = ['success' => 'Vous êtes déconnecté.'];
        $this->redirect('index.php');
    }
}
