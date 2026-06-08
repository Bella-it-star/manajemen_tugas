<?php
include 'koneksi.php';

// Logika CREATE (Proses simpan data)
if (isset($_POST['simpan'])) {
    $judul       = $_POST['judul_tugas'];
    $deskripsi   = $_POST['deskripsi'];
    $pj          = $_POST['penanggung_jawab'];
    $deadline    = $_POST['deadline'];

    $query = "INSERT INTO tasks (judul_tugas, deskripsi, penanggung_jawab, deadline) VALUES ('$judul', '$deskripsi', '$pj', '$deadline')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card p-4 shadow-sm">
            <h4>Tambah Tugas Baru</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Judul Tugas</label>
                    <input type="text" name="judul_tugas" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" required>
                </div>
                <button type="submit" name="simpan" class="btn btn-primary">Simpan Tugas</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>