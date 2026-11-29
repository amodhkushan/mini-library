<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class RegisterModel extends DBConnection
{
    public function registerUser($username, $password, $name, $nic, $email): bool
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return false;
        }

        $check = "SELECT 1 FROM user WHERE username = ? OR email = ? OR nic = ? LIMIT 1";
        $stmt = $conn->prepare($check);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("sss", $username, $email, $nic);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            return false;
        }

        $default_role = 4;

        $query = "INSERT INTO user (username, password, name, nic, email, roleid) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("sssssi", $username, $password, $name, $nic, $email, $default_role);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}
