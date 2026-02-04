<?php
include 'konek1.php';

$nama = $_GET['nama'] ?? '';

$query = "SELECT * FROM siswa_rizki WHERE nama LIKE '%$nama%'";
$result = mysqli_query($koneksiRizkiArdiansyah, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Siswa</title>

<style>
body {
  font-family: Poppins, Arial, sans-serif;
  background:#f5f7fa;
  margin:40px;
}
h1 { text-align:center; }

.filter {
  width:85%;
  margin:15px auto;
  display:flex;
  gap:10px;
}

table {
  width:85%;
  margin:auto;
  border-collapse:collapse;
  background:#fff;
}
th,td {
  border:1px solid #ddd;
  padding:10px;
  text-align:center;
}
th {
  background:#007bff;
  color:white;
}

.btn {
  padding:6px 12px;
  border-radius:5px;
  text-decoration:none;
  font-size:14px;
  color:white;
}
.btn-add { background:#28a745; }
.btn-edit { background:#007bff; }
.btn-delete { background:#dc3545; }
.btn-cetak { background:#6c757d; }
</style>

</head>
<body>

<h1>Data Siswa</h1>


<form method="GET" class="filter">
  <input type="text" name="nama" placeholder="Cari nama siswa" value="<?= $nama ?>">
  <button class="btn btn-edit">Cari</button>
  <a href="tambah1.php" class="btn btn-add">Tambah</a>
</form>


<table>
<tr>
  <th>NIS</th>
  <th>Nama</th>
  <th>Alamat</th>
  <th>Aksi</th>
</tr>

<?php if(mysqli_num_rows($result) > 0): ?>
<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
  <td><?= $row['nis']; ?></td>
  <td><?= $row['nama']; ?></td>
  <td><?= $row['alamat']; ?></td>
  <td>
    <a href="cetak.php?nis=<?= $row['nis']; ?>" class="btn btn-cetak">🖨️Cetak</a>
  </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
  <td colspan="4">Data tidak ditemukan</td>
</tr>
<?php endif; ?>
</table>

<br>
<center>
  <a href="rapot.php" class="btn btn-edit">Tabel Nilai</a>
  <a href="cetak1.php" class="btn btn-cetak">🖨️Cetak Semua</a>
</center>

</body>
</html>
