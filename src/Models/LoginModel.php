<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class LoginModel extends DBConnection
{
    public function verifyLogin($username, $password)
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return false;
        }

        $query = "SELECT id, username, password, roleid, nic FROM user WHERE username = ? LIMIT 1";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            return false;
        }

        $stored = (string)$user['password'];
        $valid = password_verify($password, $stored) || hash_equals($stored, $password);
        if (!$valid) {
            return false;
        }

        unset($user['password']);
        return $user;
    }
}
