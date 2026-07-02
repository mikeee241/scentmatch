<?php
session_start();

// Periksa kelayakan akses session, jika kosong kembalikan ke index.php
if (!isset($_SESSION['query_params'])) {
    header("Location: index.php");
    exit();
}

$user_query = $_SESSION['query_params'];
$recommendations = isset($_SESSION['perfume_recommendations']) ? $_SESSION['perfume_recommendations'] : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi - ScentMatch</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="app-container">
        <!-- Header -->
        <header class="main-header mb-4">
            <div class="logo">
                <span class="logo-icon">🔮</span>
                <h1 id="result-brand-title">ScentMatch</h1>
            </div>
            <p class="subtitle">Hasil rekomendasi cerdas wewangian parfum impian Anda</p>
        </header>

        <!-- Preferensi Pengguna Terpilih -->
        <div class="custom-card mb-4">
            <div class="card-accent-top"></div>
            <div class="p-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark"><span class="me-1">🔍</span> Preferensi Input Anda:</h5>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge text-bg-secondary px-3 py-2 rounded-pill font-monospace" style="background-color: var(--primary-color) !important;">
                        👤 Gender: <?php echo htmlspecialchars($user_query['gender']); ?>
                    </span>
                    <span class="badge text-bg-secondary px-3 py-2 rounded-pill font-monospace" style="background-color: var(--primary-light) !important;">
                        🧠 Kepribadian: <?php echo htmlspecialchars($user_query['kepribadian']); ?>
                    </span>
                    <span class="badge text-bg-secondary px-3 py-2 rounded-pill font-monospace" style="background-color: var(--accent-color) !important; color:#ffffff !important;">
                        🏃 Aktivitas: <?php echo htmlspecialchars($user_query['aktivitas']); ?>
                    </span>
                    <span class="badge text-bg-secondary px-3 py-2 rounded-pill font-monospace" style="background-color: #3d251e !important;">
                        ☁️ Cuaca: <?php echo htmlspecialchars($user_query['cuaca']); ?>
                    </span>
                    <span class="badge text-bg-info text-white px-3 py-2 rounded-pill font-monospace">
                        🕒 Waktu: <?php echo htmlspecialchars($user_query['waktu']); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Daftar Rekomendasi Parfum -->
        <main class="mb-5">
            <?php if (empty($recommendations)): ?>
                <!-- Jika tidak ada kecocokan di atas batasan (threshold) -->
                <div class="custom-card">
                    <div class="p-5 text-center">
                        <span class="fs-1">⚠️</span>
                        <h4 class="fw-bold mt-3">Tidak Ada Parfum yang Cocok</h4>
                        <p class="text-muted max-width-600 mx-auto">
                            Sistem kami belum menemukan parfum dari data survei Google Form yang memenuhi kriteria spesifik Anda saat ini. Cobalah menyetel preferensi lainnya yang lebih fleksibel!
                        </p>
                        <a href="index.php" class="btn btn-recommend mt-3">
                            <span>Ulangi Pencarian</span>
                            <span>🔄</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h3 class="fw-bold text-dark m-0">
                            Daftar Rekomendasi Parfum Teratas
                        </h3>
                        <p class="text-muted small m-0">Berikut parfum dengan tingkat efisiensi pencocokan kriteria tertinggi.</p>
                    </div>
                    <div class="col-auto">
                        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm btn-sm">
                            <span>🔄 Cari Ulang</span>
                        </a>
                    </div>
                </div>

                <!-- Grid Rekomendasinya -->
                <div class="recommendation-grid">
                    <?php 
                    $rank = 1;
                    foreach ($recommendations as $perfume): 
                        // Ambil 3 peringkat teratas atau semua yang cocok
                        $is_top_match = ($rank === 1);
                    ?>
                        <div class="perfume-recommendation-card h-100">
                            <!-- Ribbon Penanda Peringkat 1 -->
                            <?php if ($is_top_match): ?>
                                <span class="match-ribbon">
                                    🌟 Akurasi Terbaik
                                </span>
                            <?php endif; ?>

                            <div class="perfume-card-body d-flex flex-column justify-content-between">
                                <div>
                                    <span class="perfume-brand">
                                        Rekomendasi #<?php echo $rank++; ?>
                                    </span>
                                    <h4 class="perfume-name mt-1 mb-3">
                                        <?php echo htmlspecialchars($perfume['nama']); ?>
                                    </h4>

                                    <!-- Panel Stats: Frekuensi & Score -->
                                    <div class="stats-panel">
                                        <div class="stat-item">
                                            <div class="stat-val"><?php echo $perfume['total_kemunculan']; ?>x</div>
                                            <div class="stat-lbl">Frekuensi Data</div>
                                        </div>
                                        <div class="stat-item">
                                            <div class="stat-val text-success"><?php echo $perfume['max_percentage']; ?>%</div>
                                            <div class="stat-lbl">Kecocokan</div>
                                        </div>
                                    </div>

                                    <!-- Progress Bar Tingkat Cocok -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small text-muted fw-bold">Tingkat Keselarasan Aroma:</span>
                                            <span class="small fw-bold text-dark"><?php echo $perfume['max_percentage']; ?>%</span>
                                        </div>
                                        <div class="progress-container">
                                            <div class="progress-bar-custom" style="width: <?php echo $perfume['max_percentage']; ?>%"></div>
                                        </div>
                                    </div>

                                    <!-- Tag Kecocokan yang Memuaskan -->
                                    <div class="attribute-badge-container">
                                        <span class="badge-attr">🏷️ <?php echo htmlspecialchars($perfume['gender_tag']); ?></span>
                                        <span class="badge-attr">✨ <?php echo htmlspecialchars($perfume['kepribadian_tag']); ?></span>
                                        <span class="badge-attr">🛹 <?php echo htmlspecialchars($perfume['aktivitas_tag']); ?></span>
                                        <span class="badge-attr">🌤️ <?php echo htmlspecialchars($perfume['cuaca_tag']); ?></span>
                                        <span class="badge-attr">⏰ <?php echo htmlspecialchars($perfume['waktu_tag']); ?></span>
                                    </div>
                                </div>

                                <!-- Alasan Deskripsi Dinamis Rekomendasi -->
                                <div class="reason-box">
                                    <strong>💡 Alasan Rekomendasi:</strong><br>
                                    Parfum <?php echo htmlspecialchars($perfume['nama']); ?> memiliki intensitas kecocokan sebesar <?php echo $perfume['max_percentage']; ?>% bagi preferensi Anda. Dalam riwayat dataset Google Form kami, wewangian ini disarankan sebanyak <?php echo $perfume['total_kemunculan']; ?> kali oleh responden berkepribadian <em><?php echo htmlspecialchars($perfume['kepribadian_tag']); ?></em> saat melakukan aktivitas <em><?php echo htmlspecialchars($perfume['aktivitas_tag']); ?></em>.
                                    <ul class="m-0 mt-2 ps-3 small text-muted">
                                        <?php foreach ($perfume['matched_reasons'] as $reason): ?>
                                            <li><?php echo htmlspecialchars($reason); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Menampilkan Seluruh Database CSV Terintegrasi untuk Verifikasi Transparan -->
            <div class="mt-5">
                <div class="custom-card">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold m-0"><span class="me-2">📊</span> Dataset Survei Google Form (Parfum asli)</h5>
                                <p class="text-muted small m-0">Menampilkan 10 baris pertama dataset survei lengkap di file parfum.csv untuk pembelajaran.</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary px-3" type="button" data-bs-toggle="collapse" data-bs-target="#datasetCollapse" aria-expanded="false" aria-controls="datasetCollapse">
                                Lihat / Sembunyikan Data
                            </button>
                        </div>
                        
                        <div class="collapse mt-3" id="datasetCollapse">
                            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-striped table-hover align-middle m-0 small">
                                    <thead class="table-dark sticky-top">
                                        <tr>
                                            <th>Gender</th>
                                            <th>Kepribadian</th>
                                            <th>Aktivitas</th>
                                            <th>Cuaca atau Suasana</th>
                                            <th>Waktu Beraktivitas</th>
                                            <th>Saran Parfum</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Baca dataset untuk dilihat siswa / guru
                                        $file_csv_path = 'data/dataset.csv';
                                        if (file_exists($file_csv_path)) {
                                            if (($handle = fopen($file_csv_path, "r")) !== FALSE) {
                                                $headers = fgetcsv($handle, 1000, ",");
                                                $count = 0;
                                                while (($data = fgetcsv($handle, 1000, ",")) !== FALSE && $count < 30) {
                                                    $row = array_combine($headers, $data);
                                                    echo "<tr>";
                                                    echo "<td>" . htmlspecialchars($row['Gender']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['Kepribadian']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['Aktivitas']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['Cuaca atau Suasana']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['Waktu Beraktivitas']) . "</td>";
                                                    echo "<td class='fw-bold text-primary'>" . htmlspecialchars($row['Saran Parfum']) . "</td>";
                                                    echo "</tr>";
                                                    $count++;
                                                }
                                                fclose($handle);
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-2 bg-light text-center border-top text-muted small">
                                Menampilkan 30 data awal teratas dari total 52 data dalam file <code>/data/dataset.csv</code>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 d-flex justify-content-center gap-3 flex-wrap">

    <a href="statistik.php"
       class="btn btn-dark px-5 py-2 rounded-pill fw-bold">
        📊 Lihat Statistik
    </a>

    <a href="index.php"
       class="btn btn-outline-secondary px-5 py-2 rounded-pill fw-bold">
        Kembali Ke Form Utama
    </a>

</div>
        </main>

        <!-- Footer -->
        <footer class="main-footer">
            <p>&copy; 2026 ScentMatch. Sistem Rekomendasi Parfum Sederhana. Dibuat untuk Tugas Sekolah Kelas 11.</p>
        </footer>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
