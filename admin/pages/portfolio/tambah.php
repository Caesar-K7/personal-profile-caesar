<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Tambah Data</p>
        <h1 class="h3 mb-1">Portfolio Section</h1>
        <p class="text-muted mb-0">Form penambahan data untuk portfolio section</p>
      </div>
    </div>
  </div>
  <div class="col-12">
    <?php
    require 'function/PortfolioFunction.php';

    if (isset($_POST['submit'])) {
      if (tambah($_POST) > 0) {
        echo "<script>
      alert('Data berhasil ditambahkan!');
      document.location.href='index.php?page=portfolio';
      </script>";
      } else {
        echo "<script>
            alert('Data gagal ditambahkan!');
      </script>";
      }
    }
    ?>
    <form action="" method="post" class="panel needs-validation" enctype="multipart/form-data" novalidate>
      <div class="panel-header">
        <div>
          <h2 class="h5 mb-1 section-title"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i><span>Form Portofolio</span></h2>
          <p class="text-muted mb-0">Isi data portfolio dengan benar.</p>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-md-12">
          <label for="judul" class="form-label">Judul</label>
          <input class="form-control" type="text" name="judul" id="judul" required>
          <div class="invalid-feedback">Judul wajib diisi.</div>
        </div>
        <div class="col-md-12">
          <label for="gambar" class="form-label">Gambar Portfolio</label>
          <input class="form-control" type="file" name="gambar" id="gambar" required>
          <div class="invalid-feedback">Gambar wajib diinput.</div>
        </div>
        <div class="col-md-12">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <input class="form-control" type="text" name="deskripsi" id="deskripsi" required>
          <div class="invalid-feedback">Deskripsi wajib diinput.</div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="index.php?page=portfolio" class="btn btn-secondary">Kembali</a>
          <button class="btn btn-primary" type="submit" name="submit">
            <i class="bi bi-send" aria-hidden="true"></i> Submit Form
          </button>
        </div>
      </div>
  </div>
  </form>
</div>
</div>