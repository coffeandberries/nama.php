
<?php

session_start();

$pdo = new PDO(
    "mysql:host=localhost;dbname=borang_permohonan;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get form data
$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_pendaftaran' => trim($_POST['no_pendaftaran'] ?? ''),
    'ic' => trim($_POST['ic'] ?? ''),
    'kelas' => trim($_POST['kelas'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'jenis_cuti' => trim($_POST['jenis_cuti'] ?? ''),
    'tarikh_mula' => trim($_POST['tarikh_mula'] ?? ''),
    'tarikh_akhir' => trim($_POST['tarikh_akhir'] ?? ''),
    'sebab' => trim($_POST['sebab'] ?? '')
];

// Validation
$errors = [];

if ($data['nama'] == '') {
    $errors['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_pendaftaran'] == '') {
    $errors['no_pendaftaran'] = 'Sila isi nombor pendaftaran pelajar.';
}

if ($data['ic'] == '') {
    $errors['ic'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['ic'])) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah angka sahaja.';
} elseif (strlen($data['ic']) != 12) {
    $errors['ic'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['kelas'] == '') {
    $errors['kelas'] = 'Sila isi kelas anda.';
}

if ($data['email'] == '') {
    $errors['email'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Alamat e-mel tidak lengkap atau tidak sah.';
}

$jenis = [
    'Cuti Sakit',
    'Cuti Kecemasan',
    'Cuti Urusan Keluarga',
    'Cuti Peribadi'
];

if (!in_array($data['jenis_cuti'], $jenis, true)) {
    $errors['jenis_cuti'] = 'Sila pilih jenis cuti yang sah.';
}

if ($data['tarikh_mula'] == '') {
    $errors['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($data['tarikh_akhir'] == '') {
    $errors['tarikh_akhir'] = 'Sila pilih tarikh akhir cuti.';
}

if (
    $data['tarikh_mula'] != '' &&
    $data['tarikh_akhir'] != '' &&
    strtotime($data['tarikh_akhir']) < strtotime($data['tarikh_mula'])
) {
    $errors['tarikh_akhir'] = 'Tarikh akhir tidak boleh lebih awal daripada tarikh mula.';
}

if ($data['sebab'] == '') {
    $errors['sebab'] = 'Sila nyatakan sebab permohonan cuti.';
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['permohonan'] = $data;

    header("Location: index.php?source=session");
    exit();
}

// Save in Session
$_SESSION['permohonan'] = $data;

// Save in Cookies for 3 minutes
setcookie(
    'permohonan',
    json_encode($data),
    time() + 180,
    '/'
);

// Check existing record in MySQL
$stmt = $pdo->prepare(
    "SELECT id FROM permohonan WHERE id = 1"
);

$stmt->execute();

$existing = $stmt->fetch(PDO::FETCH_ASSOC);

// INSERT or UPDATE
if ($existing) {

    $stmt = $pdo->prepare(
        "UPDATE permohonan SET
        nama = ?,
        no_pendaftaran = ?,
        ic = ?,
        kelas = ?,
        email = ?,
        jenis_cuti = ?,
        tarikh_mula = ?,
        tarikh_akhir = ?,
        sebab = ?
        WHERE id = 1"
    );

} else {

    $stmt = $pdo->prepare(
        "INSERT INTO permohonan
        (id, nama, no_pendaftaran, ic, kelas, email,
        jenis_cuti, tarikh_mula, tarikh_akhir, sebab)
        VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

}

$stmt->execute([
    $data['nama'],
    $data['no_pendaftaran'],
    $data['ic'],
    $data['kelas'],
    $data['email'],
    $data['jenis_cuti'],
    $data['tarikh_mula'],
    $data['tarikh_akhir'],
    $data['sebab']
]);

// Return to index.php
header("Location: index.php?source=session");
exit();

?>
