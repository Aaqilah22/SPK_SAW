<!doctype html>
<html lang="en">

<?php
include 'components/head.php';
?>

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
                <li><i class="fa fa-sticky-note"></i><a href="kriteria.php"> Kriteria</a></li>
              </ol>
            </div>
          </div>

          <!--SCRIPT HITUNG BOBOT-->
          <script>
            function fungsiku() {
              var a = (document.getElementById("peringkat_param").value).substring(0, 1);
              var b = (document.getElementById("harga_param").value).substring(0, 1);
              var c = (document.getElementById("kecepatan_param").value).substring(0, 1);
              var d = (document.getElementById("ram_param").value).substring(0, 1);
              var e = (document.getElementById("baterai_param").value).substring(0, 1);

              var total = Number(a) + Number(b) + Number(c) + Number(d) + Number(e);

              document.getElementById("peringkat").value = (Number(a) / total).toFixed(2);
              document.getElementById("harga").value = (Number(b) / total).toFixed(2);
              document.getElementById("kecepatan").value = (Number(c) / total).toFixed(2);
              document.getElementById("ram").value = (Number(d) / total).toFixed(2);
              document.getElementById("baterai").value = (Number(e) / total).toFixed(2);
            }
          </script>
          <!--END SCRIPT HITUNG-->


          <!--SCRIPT INSERT-->
          <?php
          include 'koneksi.php';

          if (isset($_POST['submit'])) {
            $harga = $_POST['harga'];
            $kecepatan = $_POST['kecepatan'];
            $ram = $_POST['ram'];
            $baterai = $_POST['baterai'];

            if ($harga == "" || $kecepatan == "" || $ram == "" || $baterai == "") {
              echo "<script>alert('Tolong lengkapi semua data!');</script>";
            } else {

              $sql = "SELECT * FROM saw_kriteria";
              $hasil = $conn->query($sql);

              if ($hasil->num_rows > 0) {
                echo "<script>alert('Hapus bobot lama sebelum input bobot baru');</script>";
              } else {

                $sql = "INSERT INTO saw_kriteria(
                    peringkat, harga, kecepatan, ram, baterai
                ) VALUES (
                    '$harga', '$kecepatan', '$ram', '$baterai'
                )";

                $conn->query($sql);
                echo "<script>alert('Bobot berhasil ditambahkan!');</script>";
              }
            }
          }
          ?>
          <!-- END SCRIPT INSERT-->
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
          <!--FORM INPUT-->
          <form class="form-validate form-horizontal" method="post" action="">

            <div class="form-group row">
              <label class="col-sm-2 col-form-label">Harga</label>
              <div class="col-sm-3">
                <select class="form-control" id="harga_param">
                  <option>> 15 juta</option>
                  <option>12 - 15 juta</option>
                  <option>9 - 12 juta</option>
                  <option>6 - 9 juta</option>
                  <option>< 6 juta</option>
                </select>
              </div>
              <div class="col-sm-1">
                <input type="text" name="harga" id="harga" class="form-control">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-2 col-form-label">Kecepatan</label>
              <div class="col-sm-3">
                <select class="form-control" id="kecepatan_param">
                  <option>Intel i3 Gen lama</option>
                  <option>Intel i3 baru</option>
                  <option>Intel i5 Low Power</option>
                  <option>Intel i5/Ryzen 5</option>
                  <option>Intel i7/Ryzen 7 ke atas</option>
                </select>
              </div>
              <div class="col-sm-1">
                <input type="text" name="kecepatan" id="kecepatan" class="form-control">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-2 col-form-label">RAM</label>
              <div class="col-sm-3">
                <select class="form-control" id="ram_param">
                  <option>4 GB</option>
                  <option>8 GB</option>
                  <option>12 GB</option>
                  <option>16 GB</option>
                  <option>> 16 GB</option>
                </select>
              </div>
              <div class="col-sm-1">
                <input type="text" name="ram" id="ram" class="form-control">
              </div>
            </div>

            <div class="form-group row">
              <label class="col-sm-2 col-form-label">Baterai</label>
              <div class="col-sm-3">
                <select class="form-control" id="baterai_param">
                  <option>< 3 jam</option>
                  <option>3 -5 jam</option>
                  <option>5 - 7 jam</option>
                  <option>7 - 10 jam</option>
                  <option>> 10 jam</option>
                </select>
              </div>
              <div class="col-sm-1">
                <input type="text" name="baterai" id="baterai" class="form-control">
              </div>

              <div class="col-sm-2">
                <button type="button" onclick="fungsiku()" class="btn btn-outline-success">
                  <i class="fa fa-calculator"></i> Hitung
                </button>
              </div>
            </div>

            <div class="mb-4">
              <button class="btn btn-outline-primary" type="submit" name="submit">
                <i class="fa fa-save"></i> Submit
              </button>
            </div>

          </form>

          <!--TABLE SHOW-->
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
