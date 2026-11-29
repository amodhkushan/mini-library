<?php

require_once __DIR__ . '/../Models/bookviewmodel.php';

class BookController
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
    }

    public function searchBooks($query)
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        return $this->bookModel->searchBooks($query);
    }
}
