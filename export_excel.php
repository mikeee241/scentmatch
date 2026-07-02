<?php

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Statistik_Parfum.xls");

$riwayat=[];

if(file_exists("data/riwayat_hasil.json")){
    $riwayat=json_decode(
        file_get_contents("data/riwayat_hasil.json"),
        true
    );
}

?>

<table border="1">

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Gender</th>
    <th>Kepribadian</th>
    <th>Aktivitas</th>
    <th>Cuaca</th>
    <th>Waktu</th>
    <th>Hasil</th>
</tr>

<?php
$no=1;

foreach($riwayat as $item):
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $item['tanggal'] ?></td>

<td><?= $item['gender'] ?></td>

<td><?= $item['kepribadian'] ?></td>

<td><?= $item['aktivitas'] ?></td>

<td><?= $item['cuaca'] ?></td>

<td><?= $item['waktu'] ?></td>

<td><?= $item['hasil'] ?></td>

</tr>

<?php endforeach; ?>

</table>