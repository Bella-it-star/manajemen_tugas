<?php 
include 'koneksi.php'; 

// Logika DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tasks WHERE id = $id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tugas Kelompok</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .card-task {
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: #ffffff;
        }
        .card-task:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        }
        .badge-status {
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
        }
        .btn-action {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3 mb-5">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="bi bi-grid-1x2-fill me-2"></i>TaskMaster.</a>
            <a href="tambah.php" class="btn btn-primary btn-action shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tugas Baru
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold m-0">Workspace Kelompok</h2>
                <p class="text-muted">Pantau kemajuan tugas dan <strong>deadline</strong> tim kamu di sini.</p>
            </div>
        </div>

        <div class="row">
            <?php
            $query = mysqli_query($koneksi, "SELECT * FROM tasks ORDER BY id DESC");
            
            // Cek jika data kosong
            if(mysqli_num_rows($query) == 0) {
                echo '
                <div class="col-12 text-center py-5">
                    <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Belum ada tugas nih. Coba klik "Tugas Baru" di atas!</p>
                </div>';
            }

            while ($data = mysqli_fetch_array($query)) {
                // Menentukan warna badge & border berdasarkan status pengerjaan
                if ($data['status'] == 'Selesai') {
                    $bg_badge = 'bg-success-subtle text-success';
                    $border_color = 'border-start border-success border-4';
                } elseif ($data['status'] == 'Proses') {
                    $bg_badge = 'bg-warning-subtle text-warning-emphasis';
                    $border_color = 'border-start border-warning border-4';
                } else {
                    $bg_badge = 'bg-danger-subtle text-danger';
                    $border_color = 'border-start border-danger border-4';
                }
            ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-task shadow-sm <?= $border_color; ?>">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title fw-bold text-dark m-0"><?= htmlspecialchars($data['judul_tugas']); ?></h5>
                                <span class="badge-status <?= $bg_badge; ?>">
                                    <?= $data['status']; ?>
                                </span>
                            </div>
                            
                            <p class="card-text text-secondary mb-4Small small-text" style="font-size: 0.9rem; min-height: 40px;">
                                <?= nl2br(htmlspecialchars($data['deskripsi'])); ?>
                            </p>
                            
                            <hr class="text-black-50 my-3">
                            
                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">PENANGGUNG JAWAB</small>
                                    <span class="fw-semibold text-dark" style="font-size: 0.85rem;">
                                        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($data['penanggung_jawab']); ?>
                                    </span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block" style="font-size: 0.75rem;">DEADLINE</small>
                                    <span class="fw-semibold text-dark" style="font-size: 0.85rem;">
                                        <i class="bi bi-calendar-event me-1"></i><?= date('d M Y', strtotime($data['deadline'])); ?>
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex gap-2 pt-2">
                                <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-outline-secondary btn-action w-50">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <a href="index.php?hapus=<?= $data['id']; ?>" class="btn btn-outline-danger btn-action w-50" onclick="return confirm('Yakin mau hapus tugas ini?')">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>