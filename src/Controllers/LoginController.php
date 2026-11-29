<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Models/LoginModel.php';

class LoginController
{
    private $loginmodel;

    public function __construct()
    {
        $this->loginmodel = new LoginModel();
    }

    public function login()
    {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->fail('Please enter your username and password.');
            return;
        }

        $user = $this->loginmodel->verifyLogin($username, $password);
        if (!$user) {
            $this->fail('Invalid username or password.');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['roleid'] = (int)$user['roleid'];
        $_SESSION['nic'] = $user['nic'];

        $destinations = [
            1 => '/Mini-Library/src/Views/AdminDashboard.php',
            2 => '/Mini-Library/src/Views/libariandashboard.php',
            3 => '/Mini-Library/src/Views/home.php',
            4 => '/Mini-Library/src/Views/home.php',
        ];

        header('Location: ' . ($destinations[$_SESSION['roleid']] ?? '/Mini-Library/index.php'));
        exit();
    }

    private function fail($message)
    {
        $_SESSION['login_error'] = $message;
        header('Location: /Mini-Library/index.php');
        exit();
    }
}

if (isset($_POST['admin-login'])) {
    (new LoginController())->login();
}
