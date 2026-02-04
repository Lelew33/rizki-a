<?php
include 'konek1.php';


if (isset($_POST['simpan'])) {
  $nis    = $_POST['nis'];
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];

 
  $id_kelas = 1;

  $sqlInsert = "INSERT INTO siswa_rizki (nis, nama, alamat, id_kelas)
                VALUES ('$nis', '$nama', '$alamat', '$id_kelas')";

  mysqli_query($koneksiRizkiArdiansyah, $sqlInsert);
}

$sql = "SELECT nis, nama, alamat FROM siswa_rizki";
$result = mysqli_query($koneksiRizkiArdiansyah, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Siswa</title>

<style>
body {
  font-family:Poppins, Arial, sans-serif;
  background:#f5f7fa;
  margin:40px;
}

h1 { text-align:center; }

form {
  width:350px;
  margin:0 auto 20px;
  background:#fff;
  padding:20px;
  border:1px solid #ddd;
  border-radius:6px;
}

input, textarea {
  width:100%;
  padding:8px;
  margin-bottom:10px;
  border:1px solid #ccc;
  border-radius:4px;
}

button {
  width:100%;
  padding:10px;
  background:#007bff;
  color:white;
  border:none;
  border-radius:4px;
  font-weight:600;
  cursor:pointer;
}

table {
  border-collapse:collapse;
  width:85%;
  margin:0 auto;
  background:#fff;
}

th, td {
  border:1px solid #ddd;
  padding:10px;
  text-align:center;
}

th {
  background:#007bff;
  color:white;
}

.no-data {
  text-align:center;
  color:#999;
}
</style>
</head>

<body>

<h1>Data Siswa</h1>

<form method="post">
  <input type="text" name="nis" placeholder="NIS" required>
  <input type="text" name="nama" placeholder="Nama Siswa" required>
  <textarea name="alamat" placeholder="Alamat" required></textarea>
  <button type="submit" name="simpan">SIMPAN</button>
 
</form>

<table>
  <tr>
    <th>NIS</th>
    <th>Nama</th>
    <th>Alamat</th>
  </tr>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $row['nis']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['alamat']; ?></td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr>
      <td colspan="3" class="no-data">Data tidak ditemukan</td>
    </tr>
  <?php endif; ?>
  
</table>

</body>
</html>
