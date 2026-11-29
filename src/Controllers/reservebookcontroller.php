<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Models/bookviewmodel.php';

class ReserveController
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function handlePostRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_reservation'])) {

            if (!isset($_SESSION['nic']) || empty($_SESSION['nic'])) {
                echo "<script>
                alert('Session Error: No user found. Please log in again.');
                window.location.href='/Mini-Library/index.php'; 
            </script>";
                exit();
            }

            $isbn = $_POST['isbn'] ?? null;
            $nic = $_SESSION['nic'];
            $dueDate = date('Y-m-d', strtotime('+14 days'));

            if (!$isbn) {
                echo "<script>alert('Error: Missing ISBN data.');</script>";
                return;
            }

            if ($this->bookModel->reserveBook($nic, $isbn, $dueDate)) {
                header('Location: bookview.php?isbn=' . rawurlencode($isbn) . '&reservation=success');
                exit();
            } else {
                header('Location: bookview.php?isbn=' . rawurlencode($isbn) . '&reservation=failed');
                exit();
            }
        }
    }

    public function getReservationData()
    {
        $isbn = $_REQUEST['isbn'] ?? null;
        if (!$isbn) {
            header('Location: /Mini-Library/src/Views/home.php');
            exit();
        }

        $book = $this->bookModel->getBookByIsbn($isbn);
        if (!$book) {
            header('Location: /Mini-Library/src/Views/home.php');
            exit();
        }

        if (!isset($book['category']))
            $book['category'] = "General";

        $book['bookprice'] = $book['bookprice'] ?? 0.00;
        $book['fineamount'] = $book['bookprice'] * 0.05;
        $book['dailyrate'] = 5;
        //$book['coverimg'] = "../../public/assets/images/coverimg/" . ($book['coverimg'] ?? 'default.jpg');

        return $book;
    }
}

$resController = new ReserveController();
$resController->handlePostRequest();
$data = $resController->getReservationData();
extract($data);

