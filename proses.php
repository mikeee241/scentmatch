<?php

date_default_timezone_set('Asia/Jakarta');

session_start();

// Memastikan form dikirimkan melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil preferensi pilihan user
    $user_gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $user_kepribadian = isset($_POST['kepribadian']) ? trim($_POST['kepribadian']) : '';
    $user_aktivitas = isset($_POST['aktivitas']) ? trim($_POST['aktivitas']) : '';
    $user_cuaca = isset($_POST['cuaca']) ? trim($_POST['cuaca']) : '';
    $user_waktu = isset($_POST['waktu']) ? trim($_POST['waktu']) : '';

    // Cek kelengkapan data input, jika kosong kembalikan ke index.php
    if (empty($user_gender) || empty($user_kepribadian) || empty($user_aktivitas) || empty($user_cuaca) || empty($user_waktu)) {
        header("Location: index.php");
        exit();
    }

    $file_path = 'data/dataset.csv';
    $raw_matches = [];

    // Membaca file CSV
    if (file_exists($file_path)) {
        if (($handle = fopen($file_path, "r")) !== FALSE) {
            // Ambil nama-nama kolom pada baris pertama (Header CSV)
            $headers = fgetcsv($handle, 1000, ",");
            
            // Loop membaca setiap baris data survei parfum pada CSV
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Kombinasikan header sebagai key array asosiatif
                $row = array_combine($headers, $data);
                
                // Menerapkan "Decision Tree" Kategori Gender terlebih dahulu:
                // Jika user memilih Laki-laki, maka hanya memproses data Laki-laki & Unisex.
                // Jika user memilih Perempuan, hanya memproses data Perempuan & Unisex.
                // Jika user melabeli Unisex, memproses semua data.
                $gender_compatible = false;
                if ($user_gender === 'Laki-laki') {
                    if ($row['Gender'] === 'Laki-laki' || $row['Gender'] === 'Unisex') {
                        $gender_compatible = true;
                    }
                } elseif ($user_gender === 'Perempuan') {
                    if ($row['Gender'] === 'Perempuan' || $row['Gender'] === 'Unisex') {
                        $gender_compatible = true;
                    }
                } else {
                    // Jika unisex atau lainnya
                    $gender_compatible = true;
                }

                // Jika lolos seleksi gender, hitung kecocokan atribut lainnya
                if ($gender_compatible) {
                    $matched_attributes = [];
                    $match_count = 0;

                    // 1. Cek Gender Match
                    if ($row['Gender'] === $user_gender) {
                        $match_count++;
                        $matched_attributes[] = "Sesuai gender " . $user_gender;
                    } elseif ($row['Gender'] === 'Unisex') {
                        $match_count++;
                        $matched_attributes[] = "Sifat aroma Unisex";
                    }

                    // 2. Cek Kepribadian Match
                    if ($row['Kepribadian'] === $user_kepribadian) {
                        $match_count++;
                        $matched_attributes[] = "Karakter cocok untuk kepribadian " . $user_kepribadian;
                    }

                    // 3. Cek Aktivitas Match
                    if ($row['Aktivitas'] === $user_aktivitas) {
                        $match_count++;
                        $matched_attributes[] = "Sangat mendukung aktivitas " . $user_aktivitas;
                    }

                    // 4. Cek Cuaca/Suasana Match
                    if ($row['Cuaca atau Suasana'] === $user_cuaca) {
                        $match_count++;
                        $matched_attributes[] = "Nyaman dipakai pada cuaca " . $user_cuaca;
                    }

                    // 5. Cek Waktu Beraktivitas Match
                    if ($row['Waktu Beraktivitas'] === $user_waktu) {
                        $match_count++;
                        $matched_attributes[] = "Aroma optimal di " . $user_waktu;
                    }

                    // Hitung tingkat kecocokan dalam persen (maksimal 5 kecocokan)
                    $percentage = round(($match_count / 5) * 100);

                    // Hanya masukkan data yang memiliki persentase kecocokan di atas 40% (minimal 2 kriteria pas)
                    if ($percentage >= 40) {
                        $row['score'] = $match_count;
                        $row['percentage'] = $percentage;
                        $row['matched_list'] = $matched_attributes;
                        $raw_matches[] = $row;
                    }
                }
            }
            fclose($handle);
        }
    }

    // Melakukan Pengelompokan & Perhitungan Frekuensi Parfum Terpilih
    // Karena satu parfum dapat disarankan berkali-kali di dataset dengan respon berbeda,
    // kita kalkulasi frekuensi kemunculannya dan persentase kualitas kecocokan terbaiknya.
    $perfume_groups = [];
    foreach ($raw_matches as $match) {
        $name = trim($match['Saran Parfum']);
        
        if (!isset($perfume_groups[$name])) {
            $perfume_groups[$name] = [
                'nama' => $name,
                'total_kemunculan' => 0,
                'max_percentage' => 0,
                'matched_reasons' => [],
                'gender_tag' => $match['Gender'],
                'kepribadian_tag' => $match['Kepribadian'],
                'aktivitas_tag' => $match['Aktivitas'],
                'cuaca_tag' => $match['Cuaca atau Suasana'],
                'waktu_tag' => $match['Waktu Beraktivitas']
            ];
        }
        
        $perfume_groups[$name]['total_kemunculan']++;
        if ($match['percentage'] > $perfume_groups[$name]['max_percentage']) {
            $perfume_groups[$name]['max_percentage'] = $match['percentage'];
            $perfume_groups[$name]['matched_reasons'] = $match['matched_list'];
            // Update tag dengan respon pencapaian terbaik
            $perfume_groups[$name]['gender_tag'] = $match['Gender'];
            $perfume_groups[$name]['kepribadian_tag'] = $match['Kepribadian'];
            $perfume_groups[$name]['aktivitas_tag'] = $match['Aktivitas'];
            $perfume_groups[$name]['cuaca_tag'] = $match['Cuaca atau Suasana'];
            $perfume_groups[$name]['waktu_tag'] = $match['Waktu Beraktivitas'];
        }
    }

    // Mengubah asosiatif menjadi index array biasa agar mudah diurutkan
    $final_recommendations = array_values($perfume_groups);

    // Mengurutkan hasil berdasarkan Persentase Kecocokan Tertinggi (max_percentage) 
    // Jika persentase sama, diurutkan berdasarkan Jumlah Kemunculan terbanyak (frekuensi terpopuler di dataset)
    usort($final_recommendations, function($a, $b) {
        if ($b['max_percentage'] === $a['max_percentage']) {
            return $b['total_kemunculan'] - $a['total_kemunculan'];
        }
        return $b['max_percentage'] - $a['max_percentage'];
    });

    // Simpan data kalkulasi ke session PHP agar dapat ditampilkan di hasil.php
    $_SESSION['perfume_recommendations'] = $final_recommendations;
    $_SESSION['query_params'] = [
        'gender' => $user_gender,
        'kepribadian' => $user_kepribadian,
        'aktivitas' => $user_aktivitas,
        'cuaca' => $user_cuaca,
        'waktu' => $user_waktu
    ];

    // ==========================================
// MENYIMPAN RIWAYAT HASIL USER
// ==========================================
$riwayat_file = 'data/riwayat_hasil.json';

// baca data lama
$riwayat = [];

if (file_exists($riwayat_file)) {
    $isi = file_get_contents($riwayat_file);

    if (!empty($isi)) {
        $riwayat = json_decode($isi, true);

        if (!is_array($riwayat)) {
            $riwayat = [];
        }
    }
}

// ambil rekomendasi terbaik
$hasil_utama = 'Tidak ditemukan';

if (!empty($final_recommendations)) {
    $hasil_utama = $final_recommendations[0]['nama'];
}

// tambah data baru
$riwayat[] = [

    'tanggal' => date('Y-m-d H:i:s'),
    'tes_jam' => date_default_timezone_get(),

    'gender' => $user_gender,
    'kepribadian' => $user_kepribadian,
    'aktivitas' => $user_aktivitas,
    'cuaca' => $user_cuaca,
    'waktu' => $user_waktu,
    'hasil' => $hasil_utama
];

// simpan kembali ke file json
file_put_contents(
    $riwayat_file,
    json_encode($riwayat, JSON_PRETTY_PRINT)
);

    // Alihkan ke halaman hasil
    header("Location: hasil.php");
    exit();

} else {
    // Jika tidak diakses melalui POST, kembalikan ke index.php
    header("Location: index.php");
    exit();
}
