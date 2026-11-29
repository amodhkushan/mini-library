<nav class="navbar">
    <div class="nav-left col-lg-4 ms-3">
        <span class="brand fw-bold">LibManage<strong>Pro</strong></span>
    </div>

    <div class="col-lg-4 d-flex justify-content-center">
        <form action="searchpage.php" method="GET" class="d-flex w-100">
            <input class="form-control me-2 rounded-4" type="search" name="query" placeholder="Search books by title, author or ISBN" aria-label="Search" required>
            <button class="btn border rounded-4" type="submit" style="border: #26322E;">Search</button>
        </form>
    </div>

    <div class="nav-right d-flex align-items-center gap-3 me-3 ms-auto">
        <div class="user-profile">
            <a href="profile.php" class="text-dark" aria-label="Profile">
                <h2 class="m-0"><i class="bi bi-person-fill"></i></h2>
            </a>
        </div>
    </div>
</nav>
