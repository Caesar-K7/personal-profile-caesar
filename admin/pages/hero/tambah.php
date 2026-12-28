<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Tambah Data</p>
        <h1 class="h3 mb-1">Hero Section</h1>
        <p class="text-muted mb-0">Form penambahan data untuk hero section</p>
      </div>
    </div>
    <a class="btn btn-primary btn-md" href="index.php?page=hero">Kembali</a>
  </div>

  <?php
  require 'function/HeroFunction.php';

  if (isset($_POST['submit'])) {
    if (tambah($_POST) > 0) {
      echo "<script>
      alert('Data berhasil ditambahkan!');
      document.location.href='index.php?page=hero';
      </script>";
    } else {
      echo "<script>
            alert('Data gagal ditambahkan!');
      </script>";
    }
  }
  ?>

  <form action="" method="post" class="panel needs-validation" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-12">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input class="form-control" type="text" name="nama_lengkap" id="nama_lengkap" required>
        <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
      </div>
      <div class="col-md-12">
        <label for="gambar" class="form-label">Gambar Hero</label>
        <input class="form-control" type="file" name="gambar" id="gambar" required>
        <div class="invalid-feedback">Gambar wajib diinput.</div>
      </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
      <button class="btn btn-primary" type="submit" name="submit">
        <i class="bi bi-send" aria-hidden="true"></i> Submit Form
      </button>
    </div>
  </form>
</div>