<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class InsertBookModel
{
    private $conn;

    public function __construct()
    {
        $db = new DBConnection();
        $this->conn = $db->getConnection();
    }

    private function getCategoryId($categoryName)
    {
        if (!$this->conn) {
            return null;
        }

        $stmt = $this->conn->prepare("SELECT categoryid FROM bookcategory WHERE category = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        if ($row) {
            return (int)$row['categoryid'];
        }

        $insert = $this->conn->prepare("INSERT INTO bookcategory (category) VALUES (?)");
        if (!$insert) {
            return null;
        }
        $insert->bind_param("s", $categoryName);
        $ok = $insert->execute();
        $insert->close();

        if (!$ok) {
            return null;
        }

        $stmt = $this->conn->prepare("SELECT categoryid FROM bookcategory WHERE category = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? (int)$row['categoryid'] : null;
    }

    public function insertBook($bookname, $isbn, $category, $author, $imgData, $bookprice, $description, $bookquantity)
    {
        if (!$this->conn) {
            return false;
        }

        $categoryid = $this->getCategoryId($category);
        if ($categoryid === null) {
            return false;
        }

        $check = $this->conn->prepare("SELECT 1 FROM book WHERE isbn = ? LIMIT 1");
        if (!$check) {
            return false;
        }
        $check->bind_param("s", $isbn);
        $check->execute();
        $check->store_result();
        $duplicate = $check->num_rows > 0;
        $check->close();

        if ($duplicate) {
            return 'duplicate';
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO book (bookname, isbn, categoryid, author, coverimg, bookprice, description, bookquantity)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssissdsi",
            $bookname,
            $isbn,
            $categoryid,
            $author,
            $imgData,
            $bookprice,
            $description,
            $bookquantity
        );

        try {
            $ok = $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            return str_contains($e->getMessage(), 'Duplicate entry') ? 'duplicate' : false;
        }

        $stmt->close();
        return $ok;
    }
}
