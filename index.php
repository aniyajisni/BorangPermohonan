<?php
session_start();

// Senarai fields
$fields = [
    "nama", "no_ic", "telefon", "email", "email_student",
    "kelas", "tarikh_keluar", "tarikh_kembali", "sebab"
];

// Data kosong
$data = array_fill_keys($fields, "");
$errors = [];
$dbError = "";

// Pilih sumber data
$source = $_GET["source"] ?? "";

if ($source == "session") {

    $data = array_merge($data, $_SESSION["form_data"] ?? []);

} elseif ($source == "cookies") {

    if (isset($_COOKIE["permohonan"])) {
        $cookieData = json_decode($_COOKIE["permohonan"], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        }
    }

} elseif ($source == "mysql") {

    try {
        $pdo = new PDO(
            "mysql:host=localhost;dbname=fasa1_db;charset=utf8mb4",
            "root",
            ""
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query("SELECT * FROM permohonan WHERE id = 1");
        $mysqlData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($mysqlData) {
            $data = array_merge($data, $mysqlData);
        }
    } catch (PDOException $e) {
        $dbError = "Sambungan MySQL gagal: " . $e->getMessage();
    }

} else {

    $data = array_merge($data, $_SESSION["form_data"] ?? []);
}

// Paparkan semula data jika validation gagal
if (isset($_SESSION["old_input"])) {
    $data = array_merge($data, $_SESSION["old_input"]);
    unset($_SESSION["old_input"]);
}

// Paparkan error
if (isset($_SESSION["errors"])) {
    $errors = $_SESSION["errors"];
    unset($_SESSION["errors"]);
}

// Function escape
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Function error
function showError($field, $errors) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small">'
            . e($errors[$field]) . '</div>';
    }
}

// WAJIB: Panggil fail HTML view di sini
require "borang.view.php";



