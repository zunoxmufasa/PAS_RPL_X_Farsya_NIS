<?php
require 'koneksi.php';
$sql = "SELECT b.kode, b.nama_barang, b.harga, k.nama_kategori
FROM barang AS b
JOIN kategori AS k ON b.id_kategori = k.id_kategori
ORDER BY k.nama_kategori, b.nama_barang";
$daftar = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Barang Koperasi Sekolah</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
<h1>Daftar Barang Koperasi Sekolah</h1>
</header>
<main class="kartu">
<p>Jumlah data: <strong><?= count($daftar) ?></strong></p>
<table>
<tr>
<th>No</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Harga</th>
</tr>
<?php foreach ($daftar as $no => $row): ?>
<tr>
<td><?= $no + 1 ?></td>
<td><?= htmlspecialchars($row['kode']) ?></td>
<td><?= htmlspecialchars($row['nama_barang']) ?></td>
<td><?= htmlspecialchars($row['nama_kategori']) ?></td>
<td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
</tr>

<?php endforeach; ?>
</table>
</main>
<footer class="footer">
<p>PAS Praktik RPL — Kelas X</p>
</footer>
</body>
</html>