
<?php
session_start();

// Sambungan  database
$pdo = new PDO(
    "mysql:host=localhost;dbname=fasa1_db;charset=utf8mb4",
    "root",
    ""
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$fields = [
    "nama", "no_ic", "telefon", "email", "kelas",
    "tarikh_keluar", "tarikh_kembali", "sebab"
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");
}


$errors = [];





$sql = "INSERT INTO permohonan
        (id, nama, no_ic, telefon, email, kelas,
         tarikh_keluar, tarikh_kembali, sebab)

        VALUES
        (1, :nama, :no_ic, :telefon, :email, :email_student, :kelas,
         :tarikh_keluar, :tarikh_kembali, :sebab)

        ON DUPLICATE KEY UPDATE
        nama = VALUES(nama),
        no_ic = VALUES(no_ic),
        telefon = VALUES(telefon),
        email = VALUES(email),
        email_student = VALUES(email_student),
        kelas = VALUES(kelas),
        tarikh_keluar = VALUES(tarikh_keluar),
        tarikh_kembali = VALUES(tarikh_kembali),
        sebab = VALUES(sebab)";

$stmt = $pdo->prepare($sql);
$stmt->execute($data);

// Kembali ke index.php
header("Location: index.php");
exit;

?>
