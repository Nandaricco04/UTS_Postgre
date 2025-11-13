<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/koneksi.php';

// Ambil semua data
$res = q('SELECT "Name", "Asal", "Lahir", "Posisi"
          FROM "MB-Data"
          ORDER BY "Name" DESC');

$rows = pg_fetch_all($res) ?: [];
?>

<!-- HTML Code -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <title>Daftar Member H2H</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg shadow-sm bg-white sticky-top z-3 mb-3" data-bs-theme="light">
        <div class="container-fluid justify-content-between px-4">
            <a class="navbar-brand">
                <img src="img/LogoH2h.png" alt="Hearts2Hearts" style="height: 40px;">
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a href="logout.php" target="_blank" class="btn btn-info text-white rounded-pill fw-semibold d-none d-lg-inline-flex align-items-center px-3 py-2">
                logout
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="data-container mt-3 mb-3">
            <h1>Daftar Member H2H</h1>
            <p><a class="btn btn-primary" href="create.php">+ Tambah Member</a></p>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="table-info">Nama</th>
                        <th class="table-info">Asal</th>
                        <th class="table-info">Lahir</th>
                        <th class="table-info">Posisi</th>
                        <th class="table-info">Aksi</th>
                    </tr>
                </thead>

                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="7">Belum ada data.</td>
                    </tr>
                    <?php else: foreach ($rows as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['Name'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['Asal'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['Lahir'] ?? '') ?></td>
                            <td><?= htmlspecialchars($r['Posisi'] ?? '') ?></td>
                            <td class="row-actions">
                                <a class="btn btn-warning" href="update.php?id=<?= urlencode($r['Name']) ?>">Ubah</a>
                                <a href="#" class="btn btn-danger" onclick="if(confirm('Hapus data ini?')) { document.getElementById('deleteForm<?= $r['Name'] ?>').submit(); }">Hapus</a>

                                <form id="deleteForm<?= $r['Name'] ?>" action="delete.php" method="post" style="display:none;">
                                    <input type="hidden" name="Name" value="<?= htmlspecialchars($r['Name']) ?>">
                                </form>
                            </td>
                        </tr>
                <?php endforeach;
                endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <div class="p-3 bg-primary mt-5">
            <p class="text-white text-center fs-5">&copy; Nanda</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>