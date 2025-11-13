<!DOCTYPE html>
<html>

<head>
    <title>H2H</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- <link rel="stylesheet" type="text/css" href="style.css"> -->
</head>

<body>
    <nav class="navbar navbar-expand-lg shadow-sm bg-white sticky-top z-3" data-bs-theme="light">
        <div class="container-fluid justify-content-between px-4">
            <a class="navbar-brand">
                <img src="img/LogoH2h.png" alt="Hearts2Hearts" style="height: 40px;">
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-3 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link fw-semibold text-info" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-info" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-info" href="#song">Song</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-info" href="#members">Members</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-info" href="#news">News</a></li>

                    <li class="nav-item d-lg-none">
                        <a href="admin/login.php" class="nav-link text-white fw-semibold">Admin</a>
                    </li>
                </ul>
            </div>

            <a href="login.php" target="_blank" class="btn btn-info text-white rounded-pill fw-semibold d-none d-lg-inline-flex align-items-center px-3 py-2">
                Admin
            </a>
        </div>
    </nav>

    <div class="container" style="margin-top: 6%; margin-bottom: 6%;">
        <div class="bg-info p-5 rounded-4 row">
            <div class="col-md-3 d-flex justify-content-center align-items-center flex-column">
                <img src="img/juun.jpeg" class="rounded-4" alt="Juun" style="height: 15rem; width: 15rem;">
                <p class="card-text text-white text-center fw-bold fs-2 mt-3">Juun</p>
            </div>
            <div class="col-md-9 d-flex align-items-center">
                <div>
                    <h3 class="text-white fs-1">Profile Member</h3>
                    <table class="h2h-profile-table">
                        <tr class="text-white fs-3">
                            <td>Full Name</td>
                            <td> : </td>
                            <td>Kim Joo Eun</td>
                        </tr>
                        <tr class="text-white fs-3">
                            <td>Asal</td>
                            <td> : </td>
                            <td>Korea Selatan</td>
                        </tr>
                        <tr class="text-white fs-3">
                            <td>Lahir</td>
                            <td> : </td>
                            <td>3 Desember 2008</td>
                        </tr>
                        <tr class="text-white fs-3">
                            <td>Posisi</td>
                            <td> : </td>
                            <td>Multi-talenta, vokal, tari, rap</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="p-3 bg-primary">
            <p class="text-white text-center fs-5">&copy; Nanda</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>