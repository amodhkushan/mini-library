<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Models/RegisterModel.php';

class RegisterController
{
    private $registerModel;

    public function __construct()
    {
        $this->registerModel = new RegisterModel();
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Bad request'];
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $name = trim($_POST['fullname'] ?? '');
        $nic = trim($_POST['nic'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($username === '' || $password === '' || $name === '' || $nic === '' || $email === '') {
            return ['success' => false, 'message' => 'All fields are required'];
        }

        if (strlen($password) > 12) {
            return ['success' => false, 'message' => 'Password must be 12 characters or fewer'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Please enter a valid email address'];
        }

        if (!preg_match('/^([0-9]{9}[vVxX]|[0-9]{12})$/', $nic)) {
            return ['success' => false, 'message' => 'Please enter a valid NIC number'];
        }

        if ($this->registerModel->registerUser($username, $password, $name, $nic, $email)) {
            return ['success' => true, 'message' => 'Registration successful'];
        }

        return ['success' => false, 'message' => 'Username, NIC, or email already exists'];
    }
}

if (isset($_POST['register'])) {
    $ctrl = new RegisterController();
    $result = $ctrl->register();

    if ($result['success']) {
        header('Location: /Mini-Library/index.php');
        exit();
    }

    $_SESSION['register_error'] = $result['message'];
    header('Location: /Mini-Library/src/Views/register.php');
    exit();
}
