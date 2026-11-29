<?php

require_once __DIR__ . '/../../Config/DBConnection.php';

class HomeModel extends DBConnection
{
    public function getHomeBooks($limit = 12)
    {
        $conn = $this->getConnection();
        if (!$conn) {
            return false;
        }

        $query = "SELECT
                    b.coverimg,
                    b.bookname,
                    b.author,
                    b.isbn,
                    b.categoryid,
                    b.description,
                    cat.category AS category_name,
                    (SELECT COUNT(*) FROM bookcopies bc WHERE bc.isbn = b.isbn AND bc.availability = 'Available') AS available_count
                  FROM book b
                  LEFT JOIN bookcategory cat ON b.categoryid = cat.categoryid
                  ORDER BY b.id DESC
                  LIMIT ?";

        $stmt = $conn->prepare($query);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result();
    }
}
