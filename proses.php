<?php
session_start();

// Halang akses terus tanpa menghantar borang
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Sambungan database
$pdo = new PDO(
    "mysql:host=localhost;dbname=fasa1_db;charset=utf8mb4",
    "root",
    ""
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Senarai fields
$fields = [
    "nama", "no_ic", "telefon", "email", "email_student",
    "kelas", "tarikh_keluar", "tarikh_kembali", "sebab"
];

// Ambil data daripada borang
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? "");
}

// Validation
$errors = [];

foreach ($fields as $field) {
    if ($data[$field] == "") {
        $errors[$field] = "Ruangan ini wajib diisi.";
    }
}

// Semak IC
if ($data["no_ic"] != "" &&
    !preg_match("/^[0-9]{12}$/", $data["no_ic"])) {
    $errors["no_ic"] = "No. IC mesti mengandungi 12 digit sahaja.";
}

// Semak telefon
if ($data["telefon"] != "" &&
    !preg_match("/^[0-9]{10,11}$/", $data["telefon"])) {
    $errors["telefon"] = "No. telefon mesti 10 hingga 11 digit.";
}

// Semak email
if ($data["email"] != "" &&
    !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Sila masukkan email yang sah.";
}

// Semak email student
if ($data["email_student"] != "" &&
    !filter_var($data["email_student"], FILTER_VALIDATE_EMAIL)) {
    $errors["email_student"] = "Sila masukkan email student yang sah.";
}

// Function semak tarikh
function validDate($date) {
    $d = DateTime::createFromFormat("!Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}

// Semak tarikh keluar
if ($data["tarikh_keluar"] != "" &&
    !validDate($data["tarikh_keluar"])) {
    $errors["tarikh_keluar"] = "Tarikh keluar tidak sah.";
}

// Semak tarikh kembali
if ($data["tarikh_kembali"] != "" &&
    !validDate($data["tarikh_kembali"])) {
    $errors["tarikh_kembali"] = "Tarikh kembali tidak sah.";
}

// Semak susunan tarikh
if (
    validDate($data["tarikh_keluar"]) &&
    validDate($data["tarikh_kembali"]) &&
    $data["tarikh_kembali"] < $data["tarikh_keluar"]
) {
    $errors["tarikh_kembali"] =
        "Tarikh kembali mesti selepas atau sama dengan tarikh keluar.";
}

// Jika ada error
if (!empty($errors)) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old_input"] = $data;

    header("Location: index.php");
    exit;
}

// Simpan dalam Session
$_SESSION["form_data"] = $data;

// Simpan dalam Cookies (5 minit)
setcookie(
    "permohonan",
    json_encode($data),
    [
        "expires" => time() + (5 * 60),
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]
);

// Kembali ke index
header("Location: index.php");
exit;