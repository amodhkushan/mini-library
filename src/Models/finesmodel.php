<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class FineModel
{
    private $db;

    public function __construct()
    {
        $database = new DBConnection();
        $this->db = $database->getConnection();
    }

    public function getFinesByNIC($nic)
    {
        if (!$this->db) {
            return false;
        }

        $sql = "SELECT b.isbn, b.duedate, b.fineamount, b.paymentstatus,
                       COALESCE(f.dailyrate, 0) AS dailyrate
                FROM borrowdetails b
                LEFT JOIN fines f ON f.id = 1
                WHERE b.nic = ? AND LOWER(b.paymentstatus) = 'unpaid'";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $nic);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        return $result;
    }
}
