
<?php
session_start();

// Sambungan database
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


$data = array_fill_keys($fields, "");
$errors = [];


$source = $_GET["source"] ?? "";

if ($source == "session") {
    $data = $_SESSION["form_data"] ?? $data;

} elseif ($source == "cookies") {
    if (isset($_COOKIE["permohonan"])) {
        $cookieData = json_decode($_COOKIE["permohonan"], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        }
    }

} elseif ($source == "mysql") {
    $stmt = $pdo->query("SELECT * FROM permohonan WHERE id = 1");
    $mysqlData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($mysqlData) {
        $data = array_merge($data, $mysqlData);
    }

} else {

    $data = $_SESSION["form_data"] ?? $data;
}


if (isset($_SESSION["old_input"])) {
    $data = array_merge($data, $_SESSION["old_input"]);
    unset($_SESSION["old_input"]);
}


if (isset($_SESSION["errors"])) {
    $errors = $_SESSION["errors"];
    unset($_SESSION["errors"]);
}


function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}


function showError($field, $errors) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger small">'
            . e($errors[$field]) . '</div>';
    }
}
?>


<?php
session_start();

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

// Data kosong
$data = array_fill_keys($fields, "");
$errors = [];

// Pilihan sumber data
$source = $_GET["source"] ?? "";

if ($source == "session") {

    $data = array_merge(
        $data,
        $_SESSION["form_data"] ?? []
    );

} elseif ($source == "cookies") {

    if (isset($_COOKIE["permohonan"])) {
        $cookieData = json_decode($_COOKIE["permohonan"], true);

        if (is_array($cookieData)) {
            $data = array_merge($data, $cookieData);
        }
    }

} elseif ($source == "mysql") {

    $stmt = $pdo->query(
        "SELECT * FROM permohonan WHERE id = 1"
    );

    $mysqlData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($mysqlData) {
        $data = array_merge($data, $mysqlData);
    }

} else {

    $data = array_merge(
        $data,
        $_SESSION["form_data"] ?? []
    );
}

// Paparkan semula input jika ada error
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
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?source=session"
           class="btn btn-primary">Session</a>

        <a href="index.php?source=cookies"
           class="btn btn-primary">Cookies</a>

        <a href="index.php?source=mysql"
           class="btn btn-primary">MySQL</a>

    </div>

    <h3 class="text-center mb-4">
        BORANG PERMOHONAN KELUAR ASRAMA
    </h3>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama" class="form-control"
                   value="<?= e($data['nama'] ?? '') ?>">

            <?php showError("nama", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="no_ic" class="form-control"
                   value="<?= e($data['no_ic'] ?? '') ?>">

            <?php showError("no_ic", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Telefon <span class="text-danger">*</span>
            </label>

            <input type="text" name="telefon" class="form-control"
                   value="<?= e($data['telefon'] ?? '') ?>">

            <?php showError("telefon", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input type="email" name="email" class="form-control"
                   value="<?= e($data['email'] ?? '') ?>">

            <?php showError("email", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email Student <span class="text-danger">*</span>
            </label>

            <input type="email" name="email_student" class="form-control"
                   value="<?= e($data['email_student'] ?? '') ?>">

            <?php showError("email_student", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>

            <input type="text" name="kelas" class="form-control"
                   value="<?= e($data['kelas'] ?? '') ?>">

            <?php showError("kelas", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Keluar <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_keluar" class="form-control"
                   value="<?= e($data['tarikh_keluar'] ?? '') ?>">

            <?php showError("tarikh_keluar", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Kembali <span class="text-danger">*</span>
            </label>

            <input type="date" name="tarikh_kembali" class="form-control"
                   value="<?= e($data['tarikh_kembali'] ?? '') ?>">

            <?php showError("tarikh_kembali", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>

            <textarea name="sebab" class="form-control"
                      rows="3"><?= e($data['sebab'] ?? '') ?></textarea>

            <?php showError("sebab", $errors); ?>
        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

</body>
</html>
