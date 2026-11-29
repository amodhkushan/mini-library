<?php

require_once __DIR__ . '/../Models/bookviewmodel.php';

class BookViewController
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function showBookDetails()
    {
        $isbn = trim($_REQUEST['isbn'] ?? '');
        if ($isbn === '') {
            return null;
        }

        $book = $this->bookModel->getBookByIsbn($isbn);
        if (!$book) {
            return null;
        }

        return [
            'mainBook' => $book,
            'relatedBooks' => $this->bookModel->getBooksByCategory($book['categoryid'], $book['isbn'], 4),
        ];
    }
}

$controller = new BookViewController();
$data = $controller->showBookDetails();

$book = $data['mainBook'] ?? null;
$relatedBooks = $data['relatedBooks'] ?? [];
