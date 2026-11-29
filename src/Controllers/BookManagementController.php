<?php

require_once __DIR__ . '/../Models/bookviewmodel.php';

class BookManagementController
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function getBooks()
    {
        $books = [];

        foreach ($this->bookModel->getManageableBooks() as $book) {
            $books[] = [
                'id' => $book['id'],
                'title' => $book['bookname'],
                'isbn' => $book['isbn'],
                'author' => $book['author'],
                'category' => $book['category'] ?? 'General',
                'description' => $book['description'],
                'copies' => (int)$book['copies'],
                'cover_image' => !empty($book['coverimg'])
                    ? 'data:image/jpeg;base64,' . base64_encode($book['coverimg'])
                    : '../../public/assets/images/no-cover.svg',
            ];
        }

        return $books;
    }

    public function getCategories()
    {
        return $this->bookModel->getCategories();
    }

    public function getBook($isbn)
    {
        $book = $this->bookModel->getBookByIsbn($isbn);
        if (!$book) {
            return null;
        }

        return [
            'id' => $book['id'],
            'title' => $book['bookname'],
            'isbn' => $book['isbn'],
            'author' => $book['author'],
            'category' => $book['category'] ?? '',
            'description' => $book['description'],
            'copies' => (int)($book['bookquantity'] ?? 0),
            'cover_image' => !empty($book['coverimg'])
                ? 'data:image/jpeg;base64,' . base64_encode($book['coverimg'])
                : '../../public/assets/images/no-cover.svg',
        ];
    }

    public function updateBook()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['update_book'])) {
            return false;
        }

        $id = (int)($_POST['id'] ?? 0);
        $bookname = trim($_POST['title'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $copies = (int)($_POST['copies'] ?? 0);

        $coverBlob = null;
        if (!empty($_FILES['cover_image']['tmp_name']) && is_uploaded_file($_FILES['cover_image']['tmp_name'])) {
            $coverBlob = file_get_contents($_FILES['cover_image']['tmp_name']);
        }

        return $this->bookModel->updateBook(
            $id,
            $bookname,
            $isbn,
            $category,
            $author,
            $description,
            $copies,
            $coverBlob
        );
    }
}
