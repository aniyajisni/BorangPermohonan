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
        <a href="index.php?source=session" class="btn btn-primary">Session</a>
        <a href="index.php?source=cookies" class="btn btn-primary">Cookies</a>
        <a href="index.php?source=mysql" class="btn btn-primary">MySQL</a>
    </div>

    <?php if (!empty($dbError)): ?>
        <div class="alert alert-warning"><?= e($dbError) ?></div>
    <?php endif; ?>

    <h3 class="text-center mb-4">
        BORANG PERMOHONAN KELUAR ASRAMA
    </h3>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama" class="form-control"
                   value="<?= e($data['nama']) ?>">
            <?php showError("nama", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_ic" class="form-control"
                   value="<?= e($data['no_ic']) ?>">
            <?php showError("no_ic", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                No. Telefon <span class="text-danger">*</span>
            </label>
            <input type="text" name="telefon" class="form-control"
                   value="<?= e($data['telefon']) ?>">
            <?php showError("telefon", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>
            <input type="text" name="email" class="form-control"
                   value="<?= e($data['email']) ?>">
            <?php showError("email", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Email Student <span class="text-danger">*</span>
            </label>
            <input type="text" name="email_student" class="form-control"
                   value="<?= e($data['email_student']) ?>">
            <?php showError("email_student", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>
            <input type="text" name="kelas" class="form-control"
                   value="<?= e($data['kelas']) ?>">
            <?php showError("kelas", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Keluar <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh_keluar" class="form-control"
                   value="<?= e($data['tarikh_keluar']) ?>">
            <?php showError("tarikh_keluar", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Tarikh Kembali <span class="text-danger">*</span>
            </label>
            <input type="date" name="tarikh_kembali" class="form-control"
                   value="<?= e($data['tarikh_kembali']) ?>">
            <?php showError("tarikh_kembali", $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>
            <textarea name="sebab" class="form-control"
                      rows="3"><?= e($data['sebab']) ?></textarea>
            <?php showError("sebab", $errors); ?>
        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

</body>
</html>
