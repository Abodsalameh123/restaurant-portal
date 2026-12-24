<?php

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo 'Please enter your email and password.';
            View::load('feane/feane_login_sign_up_page');
            exit;
        }

        $users = new Users();

        $user = $users->findByEmailOrUsername($email);

        if (!$user || !password_verify($password, $user['password'])) {
            echo 'Invalid email or password.';
            View::load('feane/feane_login_sign_up_page');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'] ?? $user['name'] ?? '';
        $_SESSION['logged_in'] = true;

        header('Location: ' . BURL . 'Home');
        exit;


    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: /');
        exit;
    }
}