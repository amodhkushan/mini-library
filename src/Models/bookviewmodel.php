<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class BookModel extends DBConnection
{
    private function connection()
    {
        $conn = $this->getConnection();
        return $conn ?: null;
    }

    public function getBookByIsbn($isbn)
    {
        $conn = $this->connection();
        if (!$conn) {
            return null;
        }

        $sql = "SELECT b.*, c.category,
                (SELECT COUNT(*) FROM bookcopies bc
                 WHERE bc.isbn = b.isbn AND bc.availability = 'Available') AS available_count
                FROM book b
                LEFT JOIN bookcategory c ON b.categoryid = c.categoryid
                WHERE b.isbn = ?";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $isbn);
        $stmt->execute();
        $book = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        return $book;
    }

    public function searchBooks($query)
    {
        $conn = $this->connection();
        if (!$conn) {
            return [];
        }

        $like = '%' . $query . '%';
        $sql = "SELECT b.*, c.category,
                (SELECT COUNT(*) FROM bookcopies bc
                 WHERE bc.isbn = b.isbn AND bc.availability = 'Available') AS available_count
                FROM book b
                LEFT JOIN bookcategory c ON b.categoryid = c.categoryid
                WHERE b.bookname LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?
                ORDER BY b.bookname ASC
                LIMIT 50";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $books;
    }

    public function getAvailableBooksByCategory($categoryId)
    {
        $conn = $this->connection();
        if (!$conn) {
            return [];
        }

        $sql = "SELECT b.*, c.category,
                (SELECT COUNT(*) FROM bookcopies bc
                 WHERE bc.isbn = b.isbn AND bc.availability = 'Available') AS available_count
                FROM book b
                JOIN bookcategory c ON b.categoryid = c.categoryid
                WHERE b.categoryid = ? AND
                      (SELECT COUNT(*) FROM bookcopies bc
                       WHERE bc.isbn = b.isbn AND bc.availability = 'Available') > 0
                ORDER BY b.bookname ASC";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $books;
    }

    public function getBooksByCategory($categoryId, $excludeIsbn, $limit = 4)
    {
        $conn = $this->connection();
        if (!$conn) {
            return [];
        }

        $stmt = $conn->prepare("SELECT * FROM book WHERE categoryid = ? AND isbn != ? LIMIT ?");
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("isi", $categoryId, $excludeIsbn, $limit);
        $stmt->execute();
        $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $books;
    }

    public function getManageableBooks()
    {
        $conn = $this->connection();
        if (!$conn) {
            return [];
        }

        $sql = "SELECT b.*, c.category,
                (SELECT COUNT(*) FROM bookcopies bc WHERE bc.isbn = b.isbn) AS copies
                FROM book b
                LEFT JOIN bookcategory c ON b.categoryid = c.categoryid
                ORDER BY b.id DESC";

        $result = $conn->query($sql);
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCategories()
    {
        $conn = $this->connection();
        if (!$conn) {
            return [];
        }

        $result = $conn->query("SELECT categoryid, category FROM bookcategory ORDER BY category ASC");
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function updateBook($id, $bookname, $isbn, $category, $author, $description, $bookquantity, $coverBlob = null)
    {
        $conn = $this->connection();
        if (!$conn || $id <= 0 || $bookname === '' || $isbn === '' || $bookquantity < 1) {
            return false;
        }

        $check = $conn->prepare("SELECT 1 FROM book WHERE id = ? LIMIT 1");
        if (!$check) {
            return false;
        }
        $check->bind_param("i", $id);
        $check->execute();
        $check->store_result();
        $exists = $check->num_rows > 0;
        $check->close();
        if (!$exists) {
            return false;
        }

        $categoryid = $this->getCategoryIdByName($category);
        if ($categoryid === null) {
            return false;
        }

        if ($coverBlob !== null) {
            $stmt = $conn->prepare(
                "UPDATE book SET bookname = ?, isbn = ?, categoryid = ?, author = ?,
                 description = ?, bookquantity = ?, coverimg = ? WHERE id = ?"
            );
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param("ssissisi", $bookname, $isbn, $categoryid, $author, $description, $bookquantity, $coverBlob, $id);
        } else {
            $stmt = $conn->prepare(
                "UPDATE book SET bookname = ?, isbn = ?, categoryid = ?, author = ?,
                 description = ?, bookquantity = ? WHERE id = ?"
            );
            if (!$stmt) {
                return false;
            }
            $stmt->bind_param("ssissii", $bookname, $isbn, $categoryid, $author, $description, $bookquantity, $id);
        }

        try {
            $ok = $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            $stmt->close();
            error_log('Book update failed: ' . $e->getMessage());
            return false;
        }

        $stmt->close();
        return $ok;
    }

    private function getCategoryIdByName($categoryName)
    {
        $conn = $this->connection();
        if (!$conn) {
            return null;
        }

        $stmt = $conn->prepare("SELECT categoryid FROM bookcategory WHERE category = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row) {
            return (int)$row['categoryid'];
        }

        $insert = $conn->prepare("INSERT INTO bookcategory (category) VALUES (?)");
        if (!$insert) {
            return null;
        }
        $insert->bind_param("s", $categoryName);
        if (!$insert->execute()) {
            $insert->close();
            return null;
        }
        $insert->close();

        $stmt = $conn->prepare("SELECT categoryid FROM bookcategory WHERE category = ?");
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ? (int)$row['categoryid'] : null;
    }

    public function reserveBook($nic, $isbn, $dueDate)
    {
        $conn = $this->connection();
        if (!$conn) {
            return false;
        }

        $conn->begin_transaction();

        try {
            $existing = $conn->prepare(
                "SELECT 1 FROM borrowdetails
                 WHERE nic = ? AND isbn = ? AND LOWER(paymentstatus) IN ('unpaid', 'pending') LIMIT 1"
            );
            $existing->bind_param("ss", $nic, $isbn);
            $existing->execute();
            $existing->store_result();
            $alreadyReserved = $existing->num_rows > 0;
            $existing->close();

            if ($alreadyReserved) {
                throw new Exception('Book already reserved by this member');
            }

            $returndate = '0000-00-00';
            $fineamount = '0.00';
            $paymentstatus = 'Pending';

            $stmt1 = $conn->prepare(
                "INSERT INTO borrowdetails (nic, isbn, duedate, returndate, fineamount, paymentstatus)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt1->bind_param("ssssss", $nic, $isbn, $dueDate, $returndate, $fineamount, $paymentstatus);
            $stmt1->execute();
            $stmt1->close();

            $stmt2 = $conn->prepare(
                "UPDATE bookcopies SET availability = 'Reserved'
                 WHERE isbn = ? AND availability = 'Available' LIMIT 1"
            );
            $stmt2->bind_param("s", $isbn);
            $stmt2->execute();
            $updated = $stmt2->affected_rows;
            $stmt2->close();

            if ($updated === 0) {
                throw new Exception('No physical copies available');
            }

            $stmt3 = $conn->prepare(
                "UPDATE book SET bookquantity = (
                    SELECT COUNT(*) FROM bookcopies bc
                    WHERE bc.isbn = book.isbn AND bc.availability = 'Available'
                 ) WHERE isbn = ?"
            );
            $stmt3->bind_param("s", $isbn);
            $stmt3->execute();
            $stmt3->close();

            $conn->commit();
            return true;
        } catch (Throwable $e) {
            $conn->rollback();
            error_log('Reservation failed: ' . $e->getMessage());
            return false;
        }
    }
}
