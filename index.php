<!DOCTYPE html>
<html>

<head>
    <title>H2H</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- <link rel="stylesheet" type="text/css" href="style.css">
    <script src="scrip.js"></script> -->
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

    <section id="home">
        <img src="img/Foto1.jpg" class="w-100 vh-90 object-fit-cover rounded-bottom-5">
        <div class="position-absolute bottom-0 end-0 p-4">
            <a href="https://youtu.be/ufwB9Uja_wM?si=iUPEs-FDxjZwAzg6"
                target="_blank"
                class="btn btn-info rounded-pill px-4 py-2 fw-semibold fs-5 shadow text-white text-decoration-none">
                Watch Now
            </a>
        </div>
    </section>


    <section id="about">
        <div class="container py-5">
            <div class="row justify-content-center align-items-center">
                <div>
                    <h1 class="text-center fw-bold mb-4 text-info">About Hearts2Hearts</h1>
                </div>
                <div class="col-lg-7 mb-4">
                    <p class="text-info fs-3">
                        Heart2Heart adalah grup K-pop yang hadir untuk menghubungkan hati para member dengan para penggemar melalui musik,
                        energi positif, dan penampilan yang penuh pesona. Setiap karya mereka membawa pesan cinta, persahabatan, serta mimpi
                        yang menginspirasi, menjadikan Heart2Heart lebih dari sekadar grup mereka adalah jembatan emosi antara musik dan pendengar.
                    </p>
                </div>
                <div class="col-lg-5 d-flex justify-content-center">
                    <img src="img/grub.png" alt="Heart2Heart Group" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </section>

    <section id="song" class="bg-info py-5">
        <div class="container">
            <div class="row justify-content-right mb-4">
                <div class="col-auto">
                    <div class="bg-white rounded-pill px-5 py-2">
                        <span class="h3 text-info fw-bold">Song</span>
                    </div>
                </div>
            </div>
            <div class="row gx-5 justify-content-center">
                <div class="col-md-4 d-flex justify-content-center">
                    <a href="https://youtu.be/n7kFRxFIPrI?si=EwVh_DC5f9eTNvYH" target="_blank"
                        class="text-decoration-none w-100">
                        <div class="card">
                            <img src="img/Song1.jpg" class="card-img-top" alt="Jiwoo">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Jiwoo</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 d-flex justify-content-center">
                    <a href="https://youtu.be/kxUA2wwYiME?si=J5Ka1mvJPYHb3QOS" target="_blank"
                        class="text-decoration-none w-100">
                        <div class="card">
                            <img src="img/Song2.jpg" class="card-img-top" alt="The Chase">
                            <div class="card-body text-center">
                                <span class="h5 text-info">The Chase</span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 d-flex justify-content-center">
                    <a href="https://youtu.be/hJ9Wp3PO3c8?si=Du_ch5UTdOTPn4_k" target="_blank"
                        class="text-decoration-none w-100">
                        <div class="card">
                            <img src="img/Song3.jpg" class="card-img-top" alt="Butterflies">
                            <div class="card-body text-center">
                                <span class="h5 text-info">Butterflies</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="members">
        <div>
            <div class="container-fluid py-5">
                <h3 class="text-center fw-bold mb-4 text-info" style="font-size:3rem;">Member Hearts2Hearts</h3>
            </div>
            <div class="container">
                <div class="row justify-content-center"> <a href="jiwoo.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/jiwoo.jpeg" class="card-img-top" alt="Jiwoo" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Jiwoo</p>
                            </div>
                        </div>
                    </a> <a href="carmen.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/carmen.jpeg" class="card-img-top" alt="Carmen" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Carmen</p>
                            </div>
                        </div>
                    </a> <a href="yuha.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/yuha.jpeg" class="card-img-top" alt="Yuha" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Yuha</p>
                            </div>
                        </div>
                    </a> <a href="juun.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/juun.jpeg" class="card-img-top" alt="Juun" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Juun</p>
                            </div>
                        </div>
                    </a> <a href="stella.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/stella.jpeg" class="card-img-top" alt="Stella" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Stella</p>
                            </div>
                        </div>
                    </a> <a href="ana.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/ana.jpeg" class="card-img-top" alt="A-na" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">A-na</p>
                            </div>
                        </div>
                    </a> <a href="yeon.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/yeon.jpeg" class="card-img-top" alt="Yeon" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Yeon</p>
                            </div>
                        </div>
                    </a> <a href="ian.php" class="text-decoration-none col-md-3 mb-3">
                        <div class="card">
                            <img src="img/ian.jpeg" class="card-img-top" alt="Ian" style="height: 20rem;">
                            <div class="card-body">
                                <p class="card-text text-info text-center fw-bold">Ian</p>
                            </div>
                        </div>
                    </a> </div>
            </div>
        </div>
    </section>

    <section id="news" class="bg-info py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-auto">
                    <div class="bg-white rounded-pill px-5 py-2">
                        <span class="h3 text-info fw-bold">News</span>
                    </div>
                </div>
            </div>
            <div>
                <a href="https://www.liputan6.com/showbiz/read/5934036/hearts2hearts-umumkan-nama-fandom-2su-yang-dibaca-ha-chu-simak-makna-di-baliknya"
                    class="text-light fs-1 text-decoration-none" target="_blank">Pengumuman Tentang: Nama Fandom Resmi</a>
            </div>
            <div>
                <a href="https://www.idntimes.com/korea/kpop/hearts2hearts-siap-comeback-oktober-00-6x7yf-1y6c3h"
                    class="text-light fs-1 text-decoration-none" target="_blank">Pengumuman Tentang: Jadwal Comeback Mini Album Pertama</a>
            </div>
            <div>
                <a href="https://www.kompas.com/hype/read/2025/09/22/073658766/hearts2hearts-umumkan-jadwal-comeback-dan-rilis-teaser-pertama-untuk-mini"
                    class="text-light fs-1 text-decoration-none" target="_blank">Pengumuman Tentang: Perilisan Mini Album FOCUS</a>
            </div>
            <div>
                <a href="https://www.detik.com/pop/korean-wave/d-8077079/hearts2hearts-debut-di-lalala-festival-2025-nyanyi-style-dan-gee"
                    class="text-light fs-1 text-decoration-none" target="_blank">Pengumuman Tentang: Penampilan di Event Besar</a>
            </div>
        </div>
    </section>

    <footer class="bg-primary p-3">
        <p class="text-white text-center fs-5 mb-0">&copy; Nanda</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>