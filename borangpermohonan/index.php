
<?php
session_start();

$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$source = $_GET['source'] ?? '';

$data = [
    'nama' => '',
    'no_pendaftaran' => '',
    'ic' => '',
    'kelas' => '',
    'email' => '',
    'jenis_cuti' => '',
    'tarikh_mula' => '',
    'tarikh_akhir' => '',
    'sebab' => ''
];

// Display Session data
if ($source == 'session' && isset($_SESSION['permohonan'])) {
    $data = $_SESSION['permohonan'];
}

// Display Cookies data
if ($source == 'cookies' && isset($_COOKIE['permohonan'])) {
    $data = json_decode($_COOKIE['permohonan'], true) ?? $data;
}

// Display MySQL data
if ($source == 'mysql') {
    $stmt = $pdo->query("SELECT * FROM permohonan WHERE id = 1");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $data = $result;
    }
}

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

function old($field, $data) {
    return htmlspecialchars($data[$field] ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Cuti Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <form method="GET" action="index.php">

            <button type="submit" name="source" value="session"
                    class="btn btn-primary">
                Session
            </button>

            <button type="submit" name="source" value="cookies"
                    class="btn btn-primary">
                Cookies
            </button>

            <button type="submit" name="source" value="mysql"
                    class="btn btn-primary">
                MySQL
            </button>

        </form>

    </div>

    <h2 class="text-center">BORANG PERMOHONAN CUTI PELAJAR</h2>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama" class="form-control"
                   value="<?= old('nama', $data) ?>">

            <div class="text-danger">
                <?= $errors['nama'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Pendaftaran Pelajar
                <span class="text-danger">*</span>
            </label>

            <input type="text" name="no_pendaftaran" class="form-control"
                   value="<?= old('no_pendaftaran', $data) ?>">

            <div class="text-danger">
                <?= $errors['no_pendaftaran'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input type="text" name="ic" class="form-control"
                   value="<?= old('ic', $data) ?>">

            <div class="text-danger">
                <?= $errors['ic'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>

            <input type="text" name="kelas" class="form-control"
                   value="<?= old('kelas', $data) ?>">

            <div class="text-danger">
                <?= $errors['kelas'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Alamat E-mel <span class="text-danger">*</span>
            </label>

            <input type="text" name="email" class="form-control"
                   value="<?= old('email', $data) ?>">

            <div class="text-danger">
                <?= $errors['email'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Jenis Cuti <span class="text-danger">*</span>
            </label>

            <select name="jenis_cuti" class="form-select">

                <option value="">Pilih Jenis Cuti</option>

                <?php
                $jenis = [
                    'Cuti Sakit',
                    'Cuti Kecemasan',
                    'Cuti Urusan Keluarga',
                    'Cuti Peribadi'
                ];

                foreach ($jenis as $pilihan) {
                    $selected = ($data['jenis_cuti'] == $pilihan)
                        ? 'selected' : '';

                    echo "<option value='" . htmlspecialchars($pilihan, ENT_QUOTES) . "' $selected>"
                        . htmlspecialchars($pilihan) . "</option>";
                }
                ?>

            </select>

            <div class="text-danger">
                <?= $errors['jenis_cuti'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Mula Cuti <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_mula" class="form-control"
                   value="<?= old('tarikh_mula', $data) ?>">

            <div class="text-danger">
                <?= $errors['tarikh_mula'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Akhir Cuti <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_akhir" class="form-control"
                   value="<?= old('tarikh_akhir', $data) ?>">

            <div class="text-danger">
                <?= $errors['tarikh_akhir'] ?? '' ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan Cuti
                <span class="text-danger">*</span>
            </label>

            <textarea name="sebab" class="form-control"
                      rows="3"><?= old('sebab', $data) ?></textarea>

            <div class="text-danger">
                <?= $errors['sebab'] ?? '' ?>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

</body>
</html>
