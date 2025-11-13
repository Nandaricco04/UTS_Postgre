<?php
require __DIR__ . '/koneksi.php';

$err = '';
$id = (string)($_GET['Name'] ?? $_GET['id'] ?? '');

if ($id === '') {
    http_response_code(400);
    exit('Name tidak valid.');
}

try {
    $res = qparams('SELECT "Name", "Asal", "Lahir", "Posisi" FROM public."MB-Data" WHERE "Name"=$1', [$id]);
    $row = pg_fetch_assoc($res);
    if (!$row) {
        http_response_code(404);
        exit('Data tidak ditemukan.');
    }
} catch (Throwable $e) {
    exit('Error: ' . htmlspecialchars($e->getMessage()));
}

$Name = $row['Name'];
$Asal = $row['Asal'];
$Posisi = $row['Posisi'];
$Lahir = $row['Lahir'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Name     = trim($_POST['Name'] ?? '');
    $Asal     = trim($_POST['Asal'] ?? '');
    $Posisi   = trim($_POST['Posisi'] ?? '');
    $Lahir = trim($_POST['Lahir'] ?? '');

    if ($Name === '' || $Asal === '' || $Posisi === '' || $Lahir === '') {
        $err = 'Semua field wajib diisi.';
    } else {
        try {
            qparams(
                'UPDATE public."MB-Data"
                   SET "Name"=$1, "Asal"=$2, "Lahir"=NULLIF($3, \'\'), "Posisi"=NULLIF($4, \'\')
                 WHERE "Name"=$5',
                [$Name, $Asal, $Lahir, $Posisi, $id]
            );
            header('Location: data.php');
            exit;
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Daftar Member H2H</title>
    <style>
        .bodytable {
            max-width: 920px;
            margin: 24px auto;
            height: 78vh;
            padding: 0 12px
        }

        label {
            display: block;
            margin-top: 10px;
            color: #5aafff;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 4px;
        }

        .btn {
            padding: 8px 12px;
            border: 1px solid #999;
            border-radius: 6px;
            background: #f6f6f6;
            text-decoration: none;
            color: #5aafff;
        }

        .alert {
            padding: 10px;
            border-radius: 6px;
            margin: 10px 0
        }

        .alert.error {
            background: #ffe9e9;
            border: 1px solid #e99
        }

        .main-table-title {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2em;
            font-weight: bold;
            color: #5aafff;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="logo-container">
            <img src="img/LogoH2h.png" class="logo">
            <h1 class="logo-text">Hearts2Hearth</h1>
        </div>
        <div class="nav-links">
            <a href="index.html" class="nav-link">Home</a>
            <a href="index.html#about" class="nav-link">About</a>
            <a href="index.html#song" class="nav-link">Song</a>
            <a href="index.html#members" class="nav-link">Members</a>
            <a href="index.html#news" class="nav-link">News</a>
            <a href="data.php" class="nav-link">Data</a>
        </div>
    </nav>

    <div class="bodytable">
        <div class="main-table-title">
            <h1>Ubah Member</h1>
        </div>

        <?php if ($err): ?>
            <div class="alert error"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Name
                <input name="Name" value="<?= htmlspecialchars($Name ?? '') ?>" required>
            </label>
            <label>Asal
                <input name="Asal" value="<?= htmlspecialchars($Asal ?? '') ?>" required>
            </label>
            <label>Lahir
                <input name="Lahir" value="<?= htmlspecialchars($Lahir ?? '') ?>" required>
            </label>
            <label>Posisi
                <input name="Posisi" value="<?= htmlspecialchars($Posisi ?? '') ?>" required>
            </label>

            <p style="margin-top:16px">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <a class="btn" href="data.php">Batal</a>
            </p>
        </form>
    </div>

    <footer>
        <div class="footer-content">
            <p>&copy; Nanda</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>

</html>