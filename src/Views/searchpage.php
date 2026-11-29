<?php
require_once __DIR__ . '/../Controllers/BookController.php';

$controller = new BookController();
$query = trim($_REQUEST['query'] ?? '');
$books = $controller->searchBooks($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books</title>
    <link rel="stylesheet" href="../../public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../public/assets/css/searchpage.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-normal"><i class="bi bi-journal-richtext h2 me-3"></i>Search Books</h2>
            <p class="text-muted"> by Book Name, Author Name or ISBN...</p>
        </div>

        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form action="searchpage.php" method="GET" class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-pill-start">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="query" class="form-control border-start-0 rounded-pill-end shadow-sm py-2"
                        value="<?php echo htmlspecialchars($query); ?>" placeholder="Enter a title, author or ISBN">
                    <button class="btn btn-success rounded-pill-end" type="submit">Search</button>
                </form>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-4 g-4">
            <?php if (!empty($books)): ?>
                <?php foreach ($books as $row): ?>
                    <?php
                    $cover = !empty($row['coverimg'])
                        ? 'data:image/jpeg;base64,' . base64_encode($row['coverimg'])
                        : '../../public/assets/images/no-cover.svg';
                    $isbn = urlencode($row['isbn']);
                    ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm text-center p-3 book-card">
                            <a href="bookview.php?isbn=<?php echo $isbn; ?>" class="text-decoration-none text-dark stretched-link">
                                <div class="mb-3" style="height: 200px;">
                                    <img src="<?php echo $cover; ?>" class="rounded h-100 w-100 shadow-sm"
                                        style="object-fit: cover;" alt="Cover">
                                </div>
                                <div class="card-body p-1">
                                    <h6 class="card-title fw-bold mb-1">
                                        <?php echo htmlspecialchars($row['bookname']); ?>
                                        <i class="bi bi-chevron-double-right small text-muted"></i>
                                    </h6>
                                    <p class="card-text text-muted small">
                                        by <?php echo htmlspecialchars($row['author']); ?>
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center text-muted">
                    <p><?php echo $query === '' ? 'Search for a book to get started.' : 'No books found. Try a different title or author.'; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="../../public/assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
