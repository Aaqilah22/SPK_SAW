<?php include 'components/head.php'; ?>
<body>

<div class="wrapper d-flex align-items-stretch">
<?php include 'components/sidebar.php'; ?>

<div id="content" class="p-4 p-md-5">
<?php include 'components/navbar.php'; ?>

<section id="main-content">
<section class="wrapper">

<div class="row">
  <div class="col-lg-12">
    <ol class="breadcrumb">
      <li><i class="fa fa-list-ol"></i><a href="penilaian.php"> Penilaian</a></li>
    </ol>
  </div>
</div>

<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {

    // Ambil data POST sesuai nama INPUT HTML
    $nama       = $_POST['nama'];
    $harga      = substr($_POST['harga'], 1, 1);
    $kecepatan  = substr($_POST['kecepatan'], 1, 1);
    $ram        = substr($_POST['ram'], 1, 1);
    $baterai    = substr($_POST['baterai'], 1, 1);

    // Validasi
    if ($nama=="" || $harga=="" || $kecepatan=="" || $ram=="" || $baterai=="") {
        echo "<script>alert('Tolong lengkapi semua data!');</script>";
    } else {

        $cek = $conn->query("SELECT * FROM saw_penilaian WHERE nama='$nama'");
        if ($cek->num_rows > 0) {
            echo "<script>alert('Penilaian untuk $nama sudah ada!');</script>";
        } else {

            // INSERT sesuai struktur tabel kamu
            $sql = "INSERT INTO saw_penilaian (nama, harga, kecepatan, ram, baterai)
                    VALUES ('$nama', '$harga', '$kecepatan', '$ram', '$baterai')";

            if ($conn->query($sql)) {
                echo "<script>alert('Penilaian berhasil ditambahkan!');</script>";
            }
        }
    }
}
?>

<form method="POST" action="">
  <!-- Alternatif -->
  <div class="form-group row">
    <label class="col-sm-2 col-form-label">Alternatif</label>
    <div class="col-sm-4">
      <select class="form-control" name="nama">
        <?php
          $hasil = $conn->query("SELECT * FROM saw_aplikasi");
          while($r = $hasil->fetch_assoc()){
              echo "<option>".$r['nama']."</option>";
          }
        ?>
      </select>
    </div>
  </div>

  <!-- Harga -->
  <div class="form-group row">
    <label class="col-sm-2 col-form-label">Harga</label>
    <div class="col-sm-4">
      <select class="form-control" name="harga">
        <option>> 15 juta</option>
        <option>12 - 15 juta</option>
        <option>9 - 12 juta</option>
        <option>6 - 9 juta</option>
        <option>< 6 juta</option>
      </select>
    </div>
  </div>

  <!-- Kecepatan -->
  <div class="form-group row">
    <label class="col-sm-2 col-form-label">Kecepatan</label>
    <div class="col-sm-4">
      <select class="form-control" name="kecepatan">
        <option>Intel i3 Gen lama</option>
        <option>Intel i3 baru</option>
        <option>Intel i5 Low Power</option>
        <option>Intel i5/Ryzen 5</option>
        <option>Intel i7/Ryzen 7 ke atas</option>
      </select>
    </div>
  </div>

  <!-- RAM -->
  <div class="form-group row">
    <label class="col-sm-2 col-form-label">RAM</label>
    <div class="col-sm-4">
      <select class="form-control" name="ram">
        <option>4GB</option>
        <option>8GB</option>
        <option>12GB</option>
        <option>16GB</option>
        <option>> 16GB</option>
      </select>
    </div>
  </div>

  <!-- Baterai -->
  <div class="form-group row">
    <label class="col-sm-2 col-form-label">Baterai</label>
    <div class="col-sm-4">
      <select class="form-control" name="baterai">
        <option>< 3 jam</option>
        <option>3 - 5 jam</option>
        <option>5 - 7 jam</option>
        <option>7 - 10 jam</option>
        <option>> 10 jam</option>
      </select>
    </div>
  </div>

  <div class="mb-4">
    <button class="btn btn-outline-primary" type="submit" name="submit">
      <i class="fa fa-save"></i> Submit
    </button>
  </div>
</form>

<!-- TABEL -->
<table class="table table-bordered">
<thead>
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>Harga</th>
  <th>Kecepatan</th>
  <th>RAM</th>
  <th>Baterai</th>
  <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$data = $conn->query("SELECT * FROM saw_penilaian ORDER BY nama ASC");
while ($r = $data->fetch_assoc()):
?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $r['nama'] ?></td>
  <td><?= $r['harga'] ?></td>
  <td><?= $r['kecepatan'] ?></td>
  <td><?= $r['ram'] ?></td>
  <td><?= $r['baterai'] ?></td>
  <td><a class="btn btn-danger" href="penilaian_hapus.php?nama=<?= $r['nama'] ?>"><i class="fa fa-close"></i></a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</section>
</section>

</div>
</div>

</body>
</html>
