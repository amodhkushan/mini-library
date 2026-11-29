<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../Controllers/BookManagementController.php';

$controller = new BookManagementController();
$books = $controller->getBooks();
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $needle = mb_strtolower($search);
    $books = array_values(array_filter($books, static function ($book) use ($needle) {
        return str_contains(mb_strtolower($book['title'] . ' ' . $book['author'] . ' ' . $book['isbn']), $needle);
    }));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management</title>
    <link rel="stylesheet" href="../../public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../public/assets/css/navsidebar.css">
    <link rel="stylesheet" href="../../public/assets/css/dashboradstyle.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <?php include __DIR__ . '/../Includes/navsidebar.php' ?>

    <div class="content d-flex flex-column flex-grow-1" id="main-content">
        <?php include __DIR__ . '/../Includes/navbar.php' ?>

        <main class="flex-grow-1" style="overflow-y: auto;">
            <div class="container my-4">
                <div class="row">
                    <h2 class="fw-bold">Book Management</h2>
                </div>
                <div class="row">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 bg-white rounded shadow-sm">
                        <form method="GET" action="bookmanagement.php" class="d-flex flex-grow-1 align-items-center gap-3" style="min-width: 300px;">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0">
                                    <i class="bi bi-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none"
                                    value="<?= htmlspecialchars($search) ?>" placeholder="Search by Title, Author, ISBN...">
                            </div>
                            <button type="submit" class="btn btn-outline-success rounded-pill">Search</button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="insertbook.php" class="btn btn-teal px-3 shadow-none" style="background-color: #728C63; color: #fff;">
                                <i class="bi bi-plus-lg me-1"></i> Add Book
                            </a>
                            <a href="returnbook.php" class="btn px-3 shadow-none"
                                style="background-color: #DCFCE7; color: #166534; border: 1px solid #BBF7D0;">
                                <i class="bi bi-arrow-return-left me-1"></i> Return Book
                            </a>
                            <a href="bookmanagement.php" class="btn px-3 shadow-none"
                                style="background-color: #E0F2FE; color: #0369A1; border: 1px solid #BAE6FD;">
                                <i class="bi bi-pencil-square me-1"></i> Edit Book
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <?php include __DIR__ . '/booktable.php'; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../../public/assets/js/navsidebar.js"></script>
    <script src="../../public/assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
