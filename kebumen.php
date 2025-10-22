<?php
session_start();
include "./koneksi.php";

 function hitung_tagihan_awal($hargaSatuan, $jumlah_kotak){
		  $tagihan_awal = $hargaSatuan * $jumlah_kotak;
      return $tagihan_awal;
	  }
  
  $cabang_restoran = ["Harmoni", "Sarinah", "Grogol", "Senayan", "Pluit", "Cempaka"];
  sort($cabang_restoran);

  // no 4
  $hargaSatuan = 50000;

  // no 9
if(isset($_POST["pesan"])){
    $cabang       = $_POST['cabang'];
    $nama         = $_POST['Nama'];
    $no_hp        = $_POST['No_hp'];
    $jumlah_kotak = $_POST['jumlah_kotak'];

    // menghitung tagihan
    $tagihan_awal = hitung_tagihan_awal($hargaSatuan, $jumlah_kotak);
    $diskon = 0;
    if($tagihan_awal >= 1000000){
        $diskon = $tagihan_awal * 0.05; // 5%
    }
    $tagihan_akhir = $tagihan_awal - $diskon;

    // simpan pelanggan
    $queryPelanggan = "INSERT INTO pelanggan (nama, no_hp) VALUES ('$nama', '$no_hp')";
    mysqli_query($koneksi, $queryPelanggan);

    // ambil id_pelanggan terakhir
    $id_pelanggan = mysqli_insert_id($koneksi);

    // simpan pemesanan
    $queryPesanan = "INSERT INTO pemesanan (id_pelanggan, cabang, jumlah_kotak, tagihan_awal, diskon, tagihan_akhir) 
                     VALUES ('$id_pelanggan', '$cabang', '$jumlah_kotak', '$tagihan_awal', '$diskon', '$tagihan_akhir')";
    mysqli_query($koneksi, $queryPesanan);

    echo "<script>alert('Pemesanan berhasil disimpan');</script>";
}

?>




<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
  />
  </head>
  <body class="bg-light">
    <!-- navbar -->
   <nav class="navbar bg-primary-opacity-50" id="navbar">
  <div class="container-fluid">
    <a class="navbar-brand text-light" href="#">
      <img src="./img/logo.jpg" alt="Logo" width="30" height="30" class="d-inline-block align-text-top rounded">
      Kebumen
    </a>
    <a class="cursor-pointer text-light" href="riwayatpemesanan.php"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</nav>

    <!-- card -->
    <div class="container mt-4">
      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-200 w-100 rounded">
            <img src="./img/getuk goreng.jpeg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Getuk Goreng</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/kentanghati.webp" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'"/>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Kentang Hati</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/nasikotak.webp" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'"/>
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Nasi Kotak</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/oseng-mercon.jpg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Oseng Mercon</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/perkedel-kentang.jpeg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Perkedel Kentang</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/sate.jpg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary d-flex justify-content-center">Sate</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/sayururap.jpg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary">Sayur Urap</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-lg">
            <div class="h-100 w-100 rounded">
            <img src="./img/tempemendoan.jpg" class="card-img-top object-fit-cover border rounded h-100 transition" style="transition: transform 0.3s ease;"
              onmouseover="this.style.transform='scale(1.1)'"
              onmouseout="this.style.transform='scale(1)'" />
            </div>
            <div class="card-body">
              <h5 class="card-title fw-bold text-primary">Tempe Mendoan</h5>
              <p class="card-text">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
              </p>
              <div class="align-items-center">
                <div class="d-flex justify-content-center gap-4">
                  <h6 class="fw-bold mt-2">Rp50.000.00</h6>
                  <a
                    class="btn btn-primary fw-bold"
                    data-bs-toggle="modal"
                    data-bs-target="#pesanModal"
                    >Pesan</a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

        
<!-- modal pemesanan -->
<div
  class="modal rounded"
  id="pesanModal"
  tabindex="-1"
  aria-labelledby="pesanModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title fw-bold text-light">FORM PEMESANAN NASI KOTAK</h5>
        <button
          type="button"
          class="btn-close bg-danger"
          data-bs-dismiss="modal"
          aria-label="Close"
        ></button>
      </div>
      <div class="modal-body">
        <div class="d-flex justify-content-center">
          <img
            src="./img/logo.jpg"
            class="w-50 h-50 rounded border border-1"
            alt="Logo"
          />
        </div>

        <!-- FORM PEMESANAN -->
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Cabang</label>
            <select class="form-control dropdown d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" style="--bs-focus-ring-color: rgba(var(--bs-warning-rgb), .25)" name="cabang" required>
              <option value="">-- Pilih Cabang --</option>
              <?php
              foreach ($cabang_restoran as $item) {
                  echo "<option value='$item'>$item</option>";
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Pemesan</label>
            <input name="Nama" type="text"  class="form-control d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" style="--bs-focus-ring-color: rgba(var(--bs-warning-rgb), .25)" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Handphone</label>
            <input name="No_hp" type="text" class="form-control d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" style="--bs-focus-ring-color: rgba(var(--bs-warning-rgb), .25)" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Jumlah Kotak</label>
            <input name="jumlah_kotak" class="form-control d-inline-flex focus-ring py-1 px-2 text-decoration-none border rounded-2" style="--bs-focus-ring-color: rgba(var(--bs-warning-rgb), .25)" required />
          </div>
          <button name="pesan" type="submit" class="btn btn-primary w-100 fw-bold">Pesan</button>
        </form>

        <!-- DETAIL PEMESANAN -->
        <?php if (isset($_POST["pesan"])): ?>
          <hr class="my-4" />
          <div class="bg-light p-3 rounded shadow-sm">
            <h5 class="fw-bold text-center mb-3">Detail Pemesanan</h5>
            <table class="table table-bordered">
              <tr>
                <th>Cabang</th>
                <td><?= htmlspecialchars($cabang) ?></td>
              </tr>
              <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($nama) ?></td>
              </tr>
              <tr>
                <th>No. HP</th>
                <td><?= htmlspecialchars($no_hp) ?></td>
              </tr>
              <tr>
                <th>Jumlah Kotak</th>
                <td><?= htmlspecialchars($jumlah_kotak) ?></td>
              </tr>
              <tr>
                <th>Harga Satuan</th>
                <td>Rp <?= number_format($hargaSatuan, 0, ',', '.') ?></td>
              </tr>
              <tr>
                <th>Tagihan Awal</th>
                <td>Rp <?= number_format($tagihan_awal, 0, ',', '.') ?></td>
              </tr>
              <tr>
                <th>Diskon</th>
                <td>Rp <?= number_format($diskon, 0, ',', '.') ?></td>
              </tr>
              <tr class="table-warning">
                <th>Total Tagihan Akhir</th>
                <td><strong>Rp <?= number_format($tagihan_akhir, 0, ',', '.') ?></strong></td>
              </tr>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

     <?php if (isset($_POST["pesan"])): ?>
<script>
  // Munculkan kembali modal setelah reload
  var pesanModal = new bootstrap.Modal(document.getElementById('pesanModal'));
  pesanModal.show();
</script>
<?php endif; ?>
  </body>
</html>
