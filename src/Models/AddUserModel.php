<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class AddUserModel extends DBConnection
{
    public function addMember($name, $nic, $email, $username, $password, $roleid, $profilepic)
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return false;
        }

        $check = $conn->prepare("SELECT 1 FROM user WHERE username = ? OR email = ? OR nic = ? LIMIT 1");
        if ($check) {
            $check->bind_param("sss", $username, $email, $nic);
            $check->execute();
            $check->store_result();
            $exists = $check->num_rows > 0;
            $check->close();
            if ($exists) {
                return false;
            }
        }

        $stmt = $conn->prepare(
            "INSERT INTO user (name, nic, email, username, password, roleid, profilepic)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sssssis", $name, $nic, $email, $username, $password, $roleid, $profilepic);

        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
