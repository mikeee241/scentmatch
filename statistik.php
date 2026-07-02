<?php
date_default_timezone_set('Asia/Jakarta');

$riwayat = [];

if(file_exists('data/riwayat_hasil.json')){
    $riwayat = json_decode(
        file_get_contents('data/riwayat_hasil.json'),
        true
    );
}

// total pengguna
$total_user = count($riwayat);

// hitung parfum terpilih
$parfum_statistik = [];

foreach($riwayat as $item){

    $nama = $item['hasil'];

    if(!isset($parfum_statistik[$nama])){
        $parfum_statistik[$nama] = 0;
    }

    $parfum_statistik[$nama]++;
}

arsort($parfum_statistik);

// =====================================
// Statistik gender
// =====================================
$gender_statistik = [];

foreach($riwayat as $item){

    $gender = $item['gender'];

    if(!isset($gender_statistik[$gender])){
        $gender_statistik[$gender] = 0;
    }

    $gender_statistik[$gender]++;
}

// =====================================
// Statistik kepribadian
// =====================================
$kepribadian_statistik = [];

foreach($riwayat as $item){

    $kep = $item['kepribadian'];

    if(!isset($kepribadian_statistik[$kep])){
        $kepribadian_statistik[$kep] = 0;
    }

    $kepribadian_statistik[$kep]++;
}

// jumlah parfum unik
$total_parfum = count($parfum_statistik);

// parfum paling populer
$parfum_teratas = '-';

if(!empty($parfum_statistik)){
    $parfum_teratas = array_key_first($parfum_statistik);
}

// =====================================
// Statistik aktivitas
// =====================================
$aktivitas_statistik = [];

foreach($riwayat as $item){

    $aktivitas = $item['aktivitas'];

    if(!isset($aktivitas_statistik[$aktivitas])){
        $aktivitas_statistik[$aktivitas] = 0;
    }

    $aktivitas_statistik[$aktivitas]++;
}

// =====================================
// Statistik cuaca
// =====================================
$cuaca_statistik = [];

foreach($riwayat as $item){

    $cuaca = $item['cuaca'];

    if(!isset($cuaca_statistik[$cuaca])){
        $cuaca_statistik[$cuaca] = 0;
    }

    $cuaca_statistik[$cuaca]++;
}

// =====================================
// TOP 3 parfum
// =====================================
$top3_parfum = array_slice(
    $parfum_statistik,
    0,
    3,
    true
);

// =====================================
// Insight otomatis
// =====================================

// gender dominan
$gender_terbanyak = '-';
if(!empty($gender_statistik)){
    arsort($gender_statistik);
    $gender_terbanyak = array_key_first($gender_statistik);
}

// kepribadian dominan
$kepribadian_terbanyak = '-';
if(!empty($kepribadian_statistik)){
    arsort($kepribadian_statistik);
    $kepribadian_terbanyak = array_key_first($kepribadian_statistik);
}

// persentase parfum favorit
$persen_parfum_teratas = 0;

if(
    $total_user > 0 &&
    isset($parfum_statistik[$parfum_teratas])
){
    $persen_parfum_teratas =
        round(
            ($parfum_statistik[$parfum_teratas] / $total_user)
            * 100
        );
}

// =====================================
// Statistik penggunaan per tanggal
// =====================================
$tanggal_statistik = [];

foreach($riwayat as $item){

    // ambil tanggal saja
    $tanggal = date(
        'd-m-Y',
        strtotime($item['tanggal'])
    );

    if(!isset($tanggal_statistik[$tanggal])){
        $tanggal_statistik[$tanggal] = 0;
    }

    $tanggal_statistik[$tanggal]++;
}

ksort($tanggal_statistik);

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Statistik Rekomendasi</title>

    <style>

.dark a{
    color:white !important;
}

.dark b{
    color:white !important;
}

.dark .insight-item{
    color:white !important;
}

.dark canvas{
    background:#222;
}

.dark [style*="background:white"]{
    background:#222 !important;
}

.dark{
    background:#121212;
    color:white;
}

.dark h1,
.dark h2,
.dark h3,
.dark h4,
.dark h5,
.dark p,
.dark span,
.dark td,
.dark th,
.dark div{
    color:white;
}

.dark .grafik-title{
    color:white !important;
}

.dark .grafik-card{
    background:#222 !important;
}

.dark table{
    background:#1f1f1f;
}

.dark th{
    background:#333;
}

.dark .card-stat,
.dark .top3-card,
.dark .insight-box{
    background:#222;
    color:white;
}

.dark .top3-count{
    color:#ddd;
}

.insight-box{
    background:#fff;
    padding:30px;
    border-radius:18px;
    margin:40px 0;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}

.insight-box h2{
    margin-top:0;
}

.insight-item{
    padding:10px 0;
    border-bottom:1px solid #eee;
}

.top3-container{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin:30px 0;
}

.top3-card{
    background:#fff;
    padding:25px;
    border-radius:18px;
    flex:1;
    min-width:220px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}

.top3-rank{
    font-size:42px;
}

.top3-name{
    font-size:20px;
    font-weight:bold;
    margin:15px 0;
}

.top3-count{
    color:#666;
}

.dark{
    background:#121212;
    color:white;
}

.dark table{
    background:#1f1f1f;
}

.dark .card-stat,
.dark .top3-card,
.dark .insight-box{
    background:#222;
    color:white;
}

        .card-stat{
    background:#ffffff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 2px 12px rgba(0,0,0,.1);
    min-width:220px;
    flex:1;
}

.card-stat h2{
    margin:0;
    font-size:32px;
}

.card-stat h5{
    margin:0;
    font-size:20px;
    font-weight:bold;
}

.card-stat p{
    margin-top:10px;
    color:#666;
}

.top3-container{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
    margin:35px 0;
}

.top3-card{
    background:#ffffff;
    border-radius:18px;
    padding:25px;
    flex:1;
    min-width:250px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    text-align:center;
}

.top3-rank{
    font-size:40px;
}

.top3-name{
    font-size:20px;
    font-weight:bold;
    margin:15px 0;
}

.top3-count{
    color:#666;
}

        body{
    font-family: Arial, sans-serif;
    margin:40px;
    background:
        linear-gradient(
            135deg,
            #f5f7fa,
            #e4ecf7
        );
}

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th,td{
            border:1px solid #ccc;
            padding:10px;
            text-align:left;
        }

        th{
            background:#f5f5f5;
        }
    </style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<button
    onclick="toggleDarkMode()"
    style="
        position:fixed;
        right:20px;
        top:20px;
        z-index:999;
    ">
    🌙 Dark Mode
</button>

<body>

    <h1>📊 Statistik Hasil Rekomendasi</h1>

    <div style="
display:flex;
gap:20px;
flex-wrap:wrap;
margin:25px 0;
">

    <div class="card-stat">
        <h2><?= $total_user ?></h2>
        <p>Total Percobaan</p>
    </div>

    <div class="card-stat">
        <h2><?= $total_parfum ?></h2>
        <p>Jenis Parfum</p>
    </div>

    <div class="card-stat">
        <h5><?= $parfum_teratas ?></h5>
        <p>Parfum Terfavorit</p>
    </div>

</div>

    <p>
        Total percobaan :
        <b><?= count($riwayat) ?></b>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Gender</th>
            <th>Kepribadian</th>
            <th>Hasil</th>
        </tr>

        <?php foreach($riwayat as $index => $item): ?>

        <tr>
            <td><?= $index+1 ?></td>
            <td><?= $item['tanggal'] ?></td>
            <td><?= $item['gender'] ?></td>
            <td><?= $item['kepribadian'] ?></td>
            <td><?= $item['hasil'] ?></td>
        </tr>

        <?php endforeach; ?>

    </table>


    
    <div style="
    display:flex;
    gap:30px;
    flex-wrap:wrap;
    margin-top:40px;
">

    <div style="
        background:white;
        padding:20px;
        border-radius:15px;
        box-shadow:0 2px 10px rgba(0,0,0,.1);
        flex:1;
        min-width:400px;
    ">
        <h3>📈 Parfum Terpopuler</h3>
        <canvas id="chartParfum"></canvas>
    </div>

    <div style="
        background:white;
        padding:20px;
        border-radius:15px;
        box-shadow:0 2px 10px rgba(0,0,0,.1);
        flex:1;
        min-width:400px;
    ">
        <h3>👥 Distribusi Gender</h3>
        <canvas id="chartGender"></canvas>
    </div>

    <div style="
        background:white;
        padding:20px;
        border-radius:15px;
        box-shadow:0 2px 10px rgba(0,0,0,.1);
        flex:1;
        min-width:400px;
    ">
        <h3>🧠 Distribusi Kepribadian</h3>
        <canvas id="chartKepribadian"></canvas>
</div>

<div style="
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    flex:1;
    min-width:400px;
">
    <h3>🏃 Aktivitas</h3>
    <canvas id="chartAktivitas"></canvas>
</div>

<div style="
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    flex:1;
    min-width:400px;
">
    <h3>☁️ Cuaca</h3>
    <canvas id="chartCuaca"></canvas>
</div>
</div>
<h2 style="margin-top:50px;">
    🏆 TOP 3 PARFUM TERPOPULER
</h2>

<div class="top3-container">

<?php
$medali = ['🥇','🥈','🥉'];
$i = 0;

foreach($top3_parfum as $nama=>$jumlah):
?>

<div class="top3-card">

    <div class="top3-rank">
        <?= $medali[$i] ?>
    </div>

    <div class="top3-name">
        <?= htmlspecialchars($nama) ?>
    </div>

    <div class="top3-count">
        Direkomendasikan
        <b><?= $jumlah ?></b>
        kali
    </div>

    <div style="margin-top:10px;">
        <?= round(($jumlah/$total_user)*100) ?>%
        pengguna
    </div>

</div>

<?php
$i++;
endforeach;
?>

</div>


<div class="insight-box">

    <h2>
        💡 Insight Otomatis Sistem
    </h2>

    <div class="insight-item">
        📊 Sistem telah digunakan sebanyak
        <b><?= $total_user ?></b>
        kali.
    </div>

    <div class="insight-item">
        👤 Mayoritas pengguna adalah
        <b><?= htmlspecialchars($gender_terbanyak) ?></b>.
    </div>

    <div class="insight-item">
        🧠 Kepribadian yang paling dominan adalah
        <b><?= htmlspecialchars($kepribadian_terbanyak) ?></b>.
    </div>

    <div class="insight-item">
        🏆 Parfum paling populer adalah
        <b><?= htmlspecialchars($parfum_teratas) ?></b>.
    </div>

    <div class="insight-item">
        📈 Parfum tersebut direkomendasikan kepada
        <b><?= $persen_parfum_teratas ?>%</b>
        dari seluruh pengguna.
    </div>

    <div class="insight-item">
        ✨ Sistem telah menghasilkan
        <b><?= $total_parfum ?></b>
        jenis parfum berbeda.
    </div>

</div>

<div class="grafik-card" style="
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
    margin:40px 0;
">

<h2 class="grafik-title">
    📈 Grafik Penggunaan Sistem
</h2>

    <div style="height:320px;">
    <canvas id="chartTanggal"></canvas>
</div>

</div>

    <h2 style="margin-top:40px;">
    Ranking Parfum
</h2>

<table>
    <tr>
        <th>Ranking</th>
        <th>Parfum</th>
        <th>Total</th>
    </tr>

    <?php
    $rank = 1;
    foreach($parfum_statistik as $nama=>$jumlah):
    ?>
    <tr>
        <td><?= $rank++ ?></td>
        <td><?= $nama ?></td>
        <td><?= $jumlah ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<div style="
    margin-top:40px;
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
">

    <a href="export_excel.php"
       style="
            padding:12px 25px;
            background:#198754;
            color:white;
            text-decoration:none;
            border-radius:30px;
            font-weight:bold;
       ">
        📊 Export Excel
    </a>

    <a href="hasil.php"
       style="
            padding:12px 25px;
            background:#212529;
            color:white;
            text-decoration:none;
            border-radius:30px;
            font-weight:bold;
       ">
        ← Kembali ke Hasil
    </a>

    <a href="reset_statistik.php"
       onclick="return confirm('Reset seluruh statistik?')"
       style="
            padding:12px 25px;
            background:#dc3545;
            color:white;
            text-decoration:none;
            border-radius:30px;
            font-weight:bold;
       ">
        🗑 Reset Statistik
    </a>

    <a href="index.php"
       style="
            padding:12px 25px;
            border:2px solid #212529;
            color:#212529;
            text-decoration:none;
            border-radius:30px;
            font-weight:bold;
       ">
        🏠 Menu Utama
    </a>

</div>

<script>

// ===============================
// Dark Mode
// ===============================

function toggleDarkMode(){

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark")){
        localStorage.setItem("darkmode","on");
    }else{
        localStorage.setItem("darkmode","off");
    }

}

window.onload=function(){

    if(localStorage.getItem("darkmode")=="on"){
        document.body.classList.add("dark");
    }

}

// ===============================
// Chart
// ===============================

const parfumLabels =
<?= json_encode(array_keys($parfum_statistik)); ?>;

const parfumData = <?=
json_encode(array_values($parfum_statistik));
?>;

new Chart(
    document.getElementById('chartParfum'),
    {
        type: 'bar',
        data: {
            labels: parfumLabels,
            datasets: [{
                label: 'Jumlah',
                data: parfumData
            }]
        },
        options:{
            responsive:true,
            plugins:{
                legend:{
                    display:false
                }
            }
        }
    }
);

const genderLabels =
<?= json_encode(array_keys($gender_statistik)); ?>;

const genderData =
<?= json_encode(array_values($gender_statistik)); ?>;

new Chart(
    document.getElementById('chartGender'),
    {
        type:'pie',
        data:{
            labels:genderLabels,
            datasets:[{
                data:genderData
            }]
        },
        options:{
            responsive:true
        }
    }
);


const kepLabels =
<?= json_encode(array_keys($kepribadian_statistik)); ?>;

const kepData =
<?= json_encode(array_values($kepribadian_statistik)); ?>;

new Chart(
    document.getElementById('chartKepribadian'),
    {
        type:'doughnut',
        data:{
            labels:kepLabels,
            datasets:[{
                data:kepData
            }]
        },
        options:{
            responsive:true
        }
    }
);

const aktivitasLabels =
<?= json_encode(array_keys($aktivitas_statistik)); ?>;

const aktivitasData =
<?= json_encode(array_values($aktivitas_statistik)); ?>;

new Chart(
    document.getElementById('chartAktivitas'),
    {
        type:'bar',
        data:{
            labels:aktivitasLabels,
            datasets:[{
                label:'Aktivitas',
                data:aktivitasData
            }]
        },
        options:{
            responsive:true
        }
    }
);

const cuacaLabels =
<?= json_encode(array_keys($cuaca_statistik)); ?>;

const cuacaData =
<?= json_encode(array_values($cuaca_statistik)); ?>;

new Chart(
    document.getElementById('chartCuaca'),
    {
        type:'doughnut',
        data:{
            labels:cuacaLabels,
            datasets:[{
                data:cuacaData
            }]
        },
        options:{
            responsive:true
        }
    }
);

const tanggalLabels =
<?= json_encode(array_keys($tanggal_statistik)); ?>;

const tanggalData =
<?= json_encode(array_values($tanggal_statistik)); ?>;

new Chart(
    document.getElementById('chartTanggal'),
    {
        type:'bar',

        data:{
            labels:tanggalLabels,
            datasets:[{
                label:'Jumlah Penggunaan',
                data:tanggalData,

                barThickness:40,
                maxBarThickness:40
            }]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            scales:{
                x:{
                    offset:true
                },

                y:{
                    beginAtZero:true
                }
            }
        }
    }
);

</script>

</body>
</html>