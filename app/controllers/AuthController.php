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
                $errors[] = "Débutant, tu crois q'un mot de a passe de moins de 6 caractères te protégera ?";
            }

            if (!$errors && $this->users->findByEmail($email)) {
                $errors[] = 'Un usurpateur utilise déjà cet email...';
            }

            if (!$errors) {
                $this->users->create($nom, $email, password_hash($pwd, PASSWORD_DEFAULT));
                $_SESSION['message'] = ['success' => 'Votre avatar fut correctement créé, vous pouvez maintenant vous y connecter.'];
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
                $_SESSION['message'] = ['success' => 'Bienvenue mon Seigneur ' . $user['nom'] . ' !'];

                $this->redirect('index.php?c=Espace&a=index');
            }

            $error = "Vous ne connaissez toujours pas votre code secret ou votre email.. ?";
        }
        $this->render('auth/login', ['error' => $error]);
    }

    public function logout(): void
    {
        session_destroy();
        session_start();
        $_SESSION['message'] = ['success' => 'Bon voyage ! Vous êtes déconnecté. '];
        $this->redirect('index.php');
    }
}
