<?php
include '../koneksi.php';

$data = [];

/* Grafik 7 Hari Terakhir */
$query = "
SELECT DATE(tanggal_pinjam) as tgl, COUNT(*) as total
FROM peminjaman
WHERE tanggal_pinjam >= CURDATE() - INTERVAL 7 DAY
GROUP BY DATE(tanggal_pinjam)
ORDER BY tgl ASC
";

$result = mysqli_query($koneksi, $query);

$labels = [];
$values = [];

while($row = mysqli_fetch_assoc($result)){
    $labels[] = date('d M', strtotime($row['tgl']));
    $values[] = $row['total'];
}

/* Status Summary */
$statusQuery = "
SELECT status, COUNT(*) as total
FROM peminjaman
GROUP BY status
";

$statusRes = mysqli_query($koneksi, $statusQuery);

$statusData = [
    'pending' => 0,
    'dipinjam' => 0,
    'ditolak' => 0,
    'dikembalikan' => 0
];

while($row = mysqli_fetch_assoc($statusRes)){
    $statusData[$row['status']] = $row['total'];
}

echo json_encode([
    'labels' => $labels,
    'values' => $values,
    'status' => array_values($statusData)
]);