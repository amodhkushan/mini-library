<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Models/ProfileUpdateModel.php';

class ProfileUpdateController
{
    private $ProfileUpdateModel;

    public function __construct()
    {
        $this->ProfileUpdateModel = new ProfileUpdateModel();
    }

    public function getTutorById($nic)
    {
        return $this->ProfileUpdateModel->fetch_single($nic);
    }

    public function profileUpdate()
    {
        if (empty($_SESSION['nic'])) {
            header('Location: /Mini-Library/index.php');
            exit();
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $fullname = trim($_POST['fullname'] ?? '');
        $nic = $_SESSION['nic'];
        $email = trim($_POST['email'] ?? '');

        if ($username === '' || $fullname === '' || $email === '') {
            $_SESSION['profile_error'] = 'All fields are required';
        } elseif (strlen($password) > 12) {
            $_SESSION['profile_error'] = 'Password must be 12 characters or fewer';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['profile_error'] = 'Please enter a valid email address';
        } elseif ($this->ProfileUpdateModel->profileUpdate($username, $password, $fullname, $nic, $email)) {
            if ($username !== $_SESSION['username']) {
                $_SESSION['username'] = $username;
            }
            $_SESSION['profile_success'] = 'Profile details updated successfully';
        } else {
            $_SESSION['profile_error'] = 'Could not update your profile';
        }

        header('Location: /Mini-Library/src/Views/profile.php');
        exit();
    }
}

if (isset($_POST['update_profile'])) {
    (new ProfileUpdateController())->profileUpdate();
}
