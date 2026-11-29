<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class ProfileUpdateModel extends DBConnection
{
    public function profileUpdate($username, $password, $fullname, $nic, $email)
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return false;
        }

        if ($password === '') {
            $query = "UPDATE user SET username = ?, name = ?, email = ? WHERE nic = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param("ssss", $username, $fullname, $email, $nic);
        } else {
            $query = "UPDATE user SET username = ?, password = ?, name = ?, email = ? WHERE nic = ?";
            $stmt = $conn->prepare($query);
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param("sssss", $username, $password, $fullname, $email, $nic);
        }

        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function fetch_single($nic)
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return null;
        }

        $query = "SELECT * FROM user WHERE nic = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $nic);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        return $data;
    }
}
