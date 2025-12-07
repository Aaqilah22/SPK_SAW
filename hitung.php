<?php include 'components/head.php'; ?>
<body>

<div class="wrapper d-flex align-items-stretch">
<?php include 'components/sidebar.php'; ?>

<div id="content" class="p-4 p-md-5">
<?php include 'components/navbar.php'; ?>
<section id="main-content">
<section class="wrapper">

<h3><i class="fa fa-calculator"></i> Hitung</h3>
<hr>

<?php 
include 'koneksi.php';

// === AMBIL DATA PENILAIAN ===
$data = $conn->query("SELECT * FROM saw_penilaian ORDER BY nama ASC");

// SIMPAN MATRIX X
$X = [];
while ($row = $data->fetch_assoc()) {
    $X[] = [
        "nama" => $row['nama'],
        "harga" => $row['harga'],
        "kecepatan" => $row['kecepatan'],
        "ram" => $row['ram'],
        "baterai" => $row['baterai']
    ];
}

// HITUNG NILAI MAX SETIAP KOLOM (KARENA BENEFIT)
$max_harga      = max(array_column($X, 'harga'));
$max_kecepatan  = max(array_column($X, 'kecepatan'));
$max_ram        = max(array_column($X, 'ram'));
$max_baterai    = max(array_column($X, 'baterai'));

// MATRIX TERNORMALISASI
$R = [];
foreach ($X as $row) {
    $R[] = [
        "nama"      => $row['nama'],
        "harga"     => $row['harga']     / $max_harga,
        "kecepatan" => $row['kecepatan'] / $max_kecepatan,
        "ram"       => $row['ram']       / $max_ram,
        "baterai"   => $row['baterai']   / $max_baterai
    ];
}

// BOBOT (CONTOH — SILAKAN SESUAIKAN)
$w_harga     = 0.20;
$w_kecepatan = 0.30;
$w_ram       = 0.25;
$w_baterai   = 0.25;

// HITUNG NILAI SAW
$nilai = [];
foreach ($R as $row) {
    $total =
        ($row['harga']     * $w_harga) +
        ($row['kecepatan'] * $w_kecepatan) +
        ($row['ram']       * $w_ram) +
        ($row['baterai']   * $w_baterai);

    $nilai[] = [
        "nama"  => $row['nama'],
        "nilai" => round($total, 3)
    ];
}

// RANKING
usort($nilai, function($a,$b){
    return $b['nilai'] <=> $a['nilai'];
});
?>

<!-- =============================== -->
<!-- MATRIX X -->
<!-- =============================== -->
<h4>Matrix X</h4>
<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Alternatif</th>
    <th>Harga</th>
    <th>Kecepatan</th>
    <th>RAM</th>
    <th>Baterai</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach ($X as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['harga'] ?></td>
    <td><?= $row['kecepatan'] ?></td>
    <td><?= $row['ram'] ?></td>
    <td><?= $row['baterai'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- =============================== -->
<!-- MATRIX TERNORMALISASI -->
<!-- =============================== -->
<h4>Matrix Ternormalisasi</h4>
<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Alternatif</th>
    <th>Harga</th>
    <th>Kecepatan</th>
    <th>RAM</th>
    <th>Baterai</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach ($R as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= round($row['harga'],3) ?></td>
    <td><?= round($row['kecepatan'],3) ?></td>
    <td><?= round($row['ram'],3) ?></td>
    <td><?= round($row['baterai'],3) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- =============================== -->
<!-- HITUNG SAW -->
<!-- =============================== -->
<h4>Hitung SAW</h4>
<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Nilai</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach ($nilai as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['nilai'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<!-- =============================== -->
<!-- RANKING -->
<!-- =============================== -->
<h4>Perankingan</h4>
<table class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Nilai</th>
</tr>
</thead>
<tbody>
<?php $no=1; foreach ($nilai as $row): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['nilai'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</section>
</section>

</div>
</div>

</body>
</html>
