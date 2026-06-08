<?php
include 'koneksi.php';

$id = $_GET['id'];
// Ambil data lama berdasarkan ID
$query_ambil = mysqli_query($koneksi, "SELECT * FROM tasks WHERE id = $id");
$data = mysqli_fetch_array($query_ambil);

// Logika UPDATE
if (isset($_POST['update'])) {
    $judul       = $_POST['judul_tugas'];
    $deskripsi   = $_POST['deskripsi'];
    $pj          = $_POST['penanggung_jawab'];
    $deadline    = $_POST['deadline'];
    $status      = $_POST['status'];

    $query_update = "UPDATE tasks SET judul_tugas='$judul', deskripsi='$deskripsi', penanggung_jawab='$pj', deadline='$deadline', status='$status' WHERE id=$id";
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card p-4 shadow-sm">
            <h4>Edit Tugas</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Judul Tugas</label>
                    <input type="text" name="judul_tugas" class="form-control" value="<?= $data['judul_tugas']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $data['deskripsi']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" class="form-control" value="<?= $data['penanggung_jawab']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="<?= $data['deadline']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Belum" <?= $data['status'] == 'Belum' ? 'selected' : ''; ?>>Belum</option>
                        <option value="Proses" <?= $data['status'] == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                        <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                </div>
                <button type="submit" name="update" class="btn btn-success">Update Tugas</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>