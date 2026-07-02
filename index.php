<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScentMatch - Sistem Rekomendasi Parfum</title>
    
    <!-- Bootstrap CSS (Bootstrap 5) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <div class="app-container">
        <!-- Header Aplikasi -->
        <header class="main-header">
            <div class="logo">
                <span class="logo-icon">✨</span>
                <h1 id="app-title-brand">ScentMatch</h1>
            </div>
            <p class="subtitle">
                Temukan rekomendasi aroma parfum terbaik dari dataset Google Form menggunakan algoritma pencocokan preferensi terpadu & Decision Tree sederhana.
            </p>
        </header>

        <!-- Main Form Preferensi -->
        <main class="mb-5">
            <form id="recommendationForm" action="proses.php" method="POST">
                
                <div class="custom-card">
                    <div class="card-accent-top"></div>
                    <div class="preference-section">
                        
                        <div class="row mb-4">
                            <div class="col text-center">
                                <h3 class="fw-bold text-dark m-0">Form Kriteria Preferensi Anda</h3>
                                <p class="text-muted small">Pilih jawaban pada kriteria di bawah ini untuk memulai analisis cerdas.</p>
                            </div>
                        </div>

                        <!-- 1. Gender -->
                        <div class="form-section-item mb-5">
                            <div class="section-title">
                                <span>👤</span> 1. Pilih Gender
                            </div>
                            <p class="section-desc">Karakter dasar aroma parfum disesuaikan dengan gender pengguna.</p>
                            <div class="option-grid">
                                <label class="option-card" id="gender-laki">
                                    <input type="radio" name="gender" value="Laki-laki" required>
                                    <span class="option-icon">👨</span>
                                    <span class="option-title">Laki-laki</span>
                                    <span class="option-desc">Sensasi aroma maskulin, segar & berkayu</span>
                                </label>
                                <label class="option-card" id="gender-perempuan">
                                    <input type="radio" name="gender" value="Perempuan" required>
                                    <span class="option-icon">👩</span>
                                    <span class="option-title">Perempuan</span>
                                    <span class="option-desc">Sensasi feminin lembut, wangi floral & manis</span>
                                </label>
                                <label class="option-card" id="gender-unisex">
                                    <input type="radio" name="gender" value="Unisex" required>
                                    <span class="option-icon">🧑</span>
                                    <span class="option-title">Unisex</span>
                                    <span class="option-desc">Universal, cocok untuk Pria maupun Wanita</span>
                                </label>
                            </div>
                        </div>

                        <!-- 2. Kepribadian -->
                        <div class="form-section-item mb-5">
                            <div class="section-title">
                                <span>🧠</span> 2. Pilih Kepribadian atau Kelebihan Anda
                            </div>
                            <p class="section-desc">Aroma parfum memancarkan aura kepribadian khas Anda sehari-hari.</p>
                            <div class="option-grid">
                                <label class="option-card">
                                    <input type="radio" name="kepribadian" value="Kasual/Santai" required>
                                    <span class="option-icon">🍃</span>
                                    <span class="option-title">Kasual / Santai</span>
                                    <span class="option-desc">Sederhana, tenang, ringan, & bersahabat</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="kepribadian" value="Elegan/Formal" required>
                                    <span class="option-icon">💼</span>
                                    <span class="option-title">Elegan / Formal</span>
                                    <span class="option-desc">Profesional, karismatik, mewah, & rapi</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="kepribadian" value="Ceria/Aktif" required>
                                    <span class="option-icon">⚡</span>
                                    <span class="option-title">Ceria / Aktif</span>
                                    <span class="option-desc">Berenergi tinggi, sporty, lincah, & cerah</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="kepribadian" value="Tenang/Sederhana" required>
                                    <span class="option-icon">☕</span>
                                    <span class="option-title">Tenang / Sederhana</span>
                                    <span class="option-desc">Damai, bersih, kalem, & bersahaja</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="kepribadian" value="Misterius/Berani" required>
                                    <span class="option-icon">🔮</span>
                                    <span class="option-title">Misterius / Berani</span>
                                    <span class="option-desc">Eksotis, menonjol, hangat, & berani beda</span>
                                </label>
                            </div>
                        </div>

                        <!-- 3. Aktivitas -->
                        <div class="form-section-item mb-5">
                            <div class="section-title">
                                <span>🏃</span> 3. Jenis Aktivitas Utama
                            </div>
                            <p class="section-desc">Sesuaikan parfum dengan intensitas gerakan dan keringat Anda.</p>
                            <div class="option-grid">
                                <label class="option-card">
                                    <input type="radio" name="aktivitas" value="Olahraga/Outdoor" required>
                                    <span class="option-icon">⚽</span>
                                    <span class="option-title">Olahraga / Outdoor</span>
                                    <span class="option-desc">Sangat berkeringat, butuh wewangian ekstra segar</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="aktivitas" value="Kuliah/Kerja" required>
                                    <span class="option-icon">🏫</span>
                                    <span class="option-title">Kuliah / Kerja</span>
                                    <span class="option-desc">Indoor/semi-indoor, wangi sopan & tidak menyengat</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="aktivitas" value="Hangout/Santai" required>
                                    <span class="option-icon">🍿</span>
                                    <span class="option-title">Hangout / Santai</span>
                                    <span class="option-desc">Kasual berkumpul teman, santai, dan nyaman</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="aktivitas" value="Kencan/Acara Formal" required>
                                    <span class="option-icon">🌹</span>
                                    <span class="option-title">Kencan & Acara Formal</span>
                                    <span class="option-desc">Wangi yang memikat perhatian, intens, & awet</span>
                                </label>
                            </div>
                        </div>

                        <!-- 4. Cuaca atau Suasana -->
                        <div class="form-section-item mb-5">
                            <div class="section-title">
                                <span>☀</span> 4. Kondisi Cuaca atau Suasana
                            </div>
                            <p class="section-desc">Suhu udara memengaruhi penguapan wangi (aroma) parfum.</p>
                            <div class="option-grid">
                                <label class="option-card">
                                    <input type="radio" name="cuaca" value="Panas/Cerah" required>
                                    <span class="option-icon">☀️</span>
                                    <span class="option-title">Panas / Cerah</span>
                                    <span class="option-desc">Udara terik, butuh pembawaan wangi dingin & citrusy</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="cuaca" value="Dingin/Hujan" required>
                                    <span class="option-icon">❄️</span>
                                    <span class="option-title">Dingin / Hujan</span>
                                    <span class="option-desc">Udara dingin, butuh wangi manis vanilla & rempah hangat</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="cuaca" value="Sejuk/Berangin" required>
                                    <span class="option-icon">🌬️</span>
                                    <span class="option-title">Sejuk / Berangin</span>
                                    <span class="option-desc">Udara bersahabat, cocok untuk kombinasi aroma floral/kayu</span>
                                </label>
                            </div>
                        </div>

                        <!-- 5. Waktu Beraktivitas -->
                        <div class="form-section-item mb-4">
                            <div class="section-title">
                                <span>🕒</span> 5. Waktu Utama Beraktivitas
                            </div>
                            <p class="section-desc">Pembagian waktu membantu menentukan sensasi penciuman dari pagi hingga malam.</p>
                            <div class="option-grid">
                                <label class="option-card">
                                    <input type="radio" name="waktu" value="Pagi Hari" required>
                                    <span class="option-icon">🌅</span>
                                    <span class="option-title">Pagi Hari</span>
                                    <span class="option-desc">Semangat baru pagi, aroma bersih, ringan & jernih</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="waktu" value="Siang Hari" required>
                                    <span class="option-icon">☀️</span>
                                    <span class="option-title">Siang Hari</span>
                                    <span class="option-desc">Fokus tinggi, butuh pendorong energi & kesegaran buah</span>
                                </label>
                                <label class="option-card">
                                    <input type="radio" name="waktu" value="Sore/Malam Hari" required>
                                    <span class="option-icon">🌃</span>
                                    <span class="option-title">Sore / Malam Hari</span>
                                    <span class="option-desc">Tenang & elegan, aroma manis, oud pekat & intim</span>
                                </label>
                            </div>
                        </div>

                        <!-- Button Trigger -->
                        <div class="submit-container">
                            <button type="submit" class="btn btn-recommend" id="btn-submit">
                                <span>Dapatkan Rekomendasi Parfum</span>
                                <span class="fs-5">✨</span>
                            </button>
                        </div>

                    </div>
                </div>

            </form>
        </main>

        <!-- Footer -->
        <footer class="main-footer">
            <p>&copy; 2026 ScentMatch. Sistem Rekomendasi Parfum Sederhana. Dibuat untuk Tugas Sekolah Kelas 11.</p>
            <p class="text-muted mt-1" style="font-size: 0.75rem;">Menggunakan algoritma Decision Tree & dataset survei riil hasil Google Form.</p>
        </footer>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript Interaktif Efek Active Card -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Temukan semua label dengan class "option-card"
            const optionCards = document.querySelectorAll('.option-card');
            
            optionCards.forEach(card => {
                const radioInput = card.querySelector('input[type="radio"]');
                
                // Event listener jika user mengklik card
                card.addEventListener('click', function() {
                    // Cari semua radio button di rute name yang sama untuk me-reset kelas active
                    const name = radioInput.getAttribute('name');
                    const siblings = document.querySelectorAll(`input[name="${name}"]`);
                    
                    siblings.forEach(sibling => {
                        const siblingLabel = sibling.closest('.option-card');
                        if (siblingLabel) {
                            siblingLabel.classList.remove('active');
                        }
                    });
                    
                    // Aktifkan card saat ini dan centang input radionya secara terprogram
                    card.classList.add('active');
                    radioInput.checked = true;
                });
            });

            // Beri efek default pada permulaan jika ada radio yang terpilih
            const checkedInputs = document.querySelectorAll('input[type="radio"]:checked');
            checkedInputs.forEach(input => {
                const parent = input.closest('.option-card');
                if (parent) parent.classList.add('active');
            });
        });
    </script>
</body>
</html>
