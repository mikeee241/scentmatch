<?php

file_put_contents(
    'data/riwayat_hasil.json',
    json_encode([], JSON_PRETTY_PRINT)
);

header('Location: statistik.php');
exit();