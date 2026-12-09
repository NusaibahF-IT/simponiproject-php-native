<?php
include '../config/koneksi.php';
simponi_require_login('../index.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Excel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">
    <h3>Upload Data Kegiatan (Excel)</h3>

    <form action="proses_upload.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <input type="file" name="file_excel" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Upload</button>
    </form>
</div>

</body>
</html>