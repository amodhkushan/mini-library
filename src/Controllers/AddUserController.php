<?php

require_once __DIR__ . '/../Models/AddUserModel.php';

class AddUserController
{
    private $addUserModel;

    public function __construct()
    {
        $this->addUserModel = new AddUserModel();
    }

    private function redirect($status)
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $page = str_contains($referer, 'AdminDashboard.php')
            ? 'AdminDashboard.php'
            : 'libariandashboard.php';

        header('Location: /Mini-Library/src/Views/' . $page . '?status=' . $status);
        exit();
    }

    public function formsubmit()
    {
        $requiredFields = ['name', 'nic', 'email', 'username', 'password', 'roleid'];

        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                $this->redirect('user_empty');
            }
        }

        $name = trim($_POST['name']);
        $nic = trim($_POST['nic']);
        $email = trim($_POST['email']);
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $roleid = intval($_POST['roleid']);

        if (!in_array($roleid, [1, 2, 3], true)) {
            $this->redirect('user_error');
        }

        if (strlen($password) > 12 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirect('user_error');
        }

        $profilepicData = null;
        if (!empty($_FILES['profilepic']['tmp_name']) && is_uploaded_file($_FILES['profilepic']['tmp_name'])) {
            $profilepicData = file_get_contents($_FILES['profilepic']['tmp_name']);
        }

        $result = $this->addUserModel->addMember(
            $name,
            $nic,
            $email,
            $username,
            $password,
            $roleid,
            $profilepicData
        );

        $this->redirect($result ? 'user_success' : 'user_error');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AddUserController())->formsubmit();
}
