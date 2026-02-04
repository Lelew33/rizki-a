<?php
include 'konek1.php';


$sqlRizkiArdiansyah = "SELECT * FROM nilai_rizki WHERE 1";

if (!empty($_GET['nis'])) {
    $nis = mysqli_real_escape_string($koneksiRizkiArdiansyah, $_GET['nis']);
    $sqlRizkiArdiansyah .= " AND nis LIKE '%$nis%'";
}

if (!empty($_GET['semester'])) {
    $semester = mysqli_real_escape_string($koneksiRizkiArdiansyah, $_GET['semester']);
    $sqlRizkiArdiansyah .= " AND semester = '$semester'";
}

if (!empty($_GET['tahun_ajaran'])) {
    $tahun = mysqli_real_escape_string($koneksiRizkiArdiansyah, $_GET['tahun_ajaran']);
    $sqlRizkiArdiansyah .= " AND tahun_ajaran LIKE '%$tahun%'";
}

$resultRizkiArdiansyah = $koneksiRizkiArdiansyah->query($sqlRizkiArdiansyah);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tabel Nilai</title>

  <style>
    body {
      font-family: "Poppins", Arial, sans-serif;
      background-color: #f5f7fa;
      margin: 40px;
    }
    h1 { text-align:center; }
    table {
      border-collapse: collapse;
      margin: 0 auto;
      width: 85%;
      background: #fff;
    }
    th, td {
      border:1px solid #ddd;
      padding:10px;
      text-align:center;
    }
    th { background:#007bff; color:white; }
    .btn {
      padding:8px 14px;
      border-radius:6px;
      text-decoration:none;
      font-weight:600;
      display:inline-block;
    }
    .btn-edit { background:#007bff; color:white; }
    .btn-delete { background:#dc3545; color:white; }
    .filter {
      width:85%;
      margin:15px auto;
      display:flex;
      gap:10px;
      flex-wrap:wrap;
    }
  </style>
</head>
<body>

<h1>Tabel Nilai</h1>


<div style="width:85%; margin:0 auto 10px auto;">
  <a href="tambah.php" class="btn btn-edit">TAMBAH</a>
  <a href="siswa.php" class="btn btn-edit">TABEL SISWA</a>
</div>


<form method="GET" class="filter">
  <input type="text" name="nis" placeholder="Cari NIS"
         value="<?= $_GET['nis'] ?? '' ?>">

  <select name="semester">
    <option value="">-- Semester --</option>
    <option value="Ganjil" <?= (($_GET['semester'] ?? '')=='Ganjil')?'selected':''; ?>>Ganjil</option>
    <option value="Genap" <?= (($_GET['semester'] ?? '')=='Genap')?'selected':''; ?>>Genap</option>
  </select>

  <input type="text" name="tahun_ajaran" placeholder="Tahun Ajaran"
         value="<?= $_GET['tahun_ajaran'] ?? '' ?>">

  <button type="submit" class="btn btn-edit">FILTER</button>
</form>

<table>
<tr>
  <th>ID Nilai</th>
  <th>NIS</th>
  <th>Nilai Tugas</th>
  <th>Nilai UTS</th>
  <th>Nilai UAS</th>
  <th>Nilai Akhir</th>
  <th>Deskripsi</th>
  <th>Semester</th>
  <th>Tahun Ajaran</th>
  <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($resultRizkiArdiansyah) > 0): ?>
<?php while($data = mysqli_fetch_assoc($resultRizkiArdiansyah)): ?>

<?php
$rata = ($data['nilai_tugas'] + $data['nilai_uts'] + $data['nilai_uas']) / 3;
if ($rata >= 88) {
    $x = "Sangat Baik";
} elseif ($rata >= 75) {
    $x = "Cukup Baik";
} else {
    $x = "Perlu Ditingkatkan";
}
?>

<tr>
  <td><?= $data['id_nilai']; ?></td>
  <td><?= $data['nis']; ?></td>
  <td><?= $data['nilai_tugas']; ?></td>
  <td><?= $data['nilai_uts']; ?></td>
  <td><?= $data['nilai_uas']; ?></td>
  <td style="color:red;"><?= number_format($rata,2); ?></td>
  <td style="color:red;"><?= $x; ?></td>
  <td><?= $data['semester']; ?></td>
  <td><?= $data['tahun_ajaran']; ?></td>
  <td>
    <a href="edit.php?id_nilai=<?= $data['id_nilai']; ?>" class="btn btn-edit">EDIT</a>
    <a href="delete.php?delete_nilai=<?= $data['id_nilai']; ?>"
       class="btn btn-delete"
       onclick="return confirm('Yakin data ingin dihapus?')">HAPUS</a>
  </td>
</tr>

<?php endwhile; ?>
<?php else: ?>
<tr>
  <td colspan="10">Data tidak ditemukan</td>
</tr>
<?php endif; ?>
</table>

</body>
</html>
