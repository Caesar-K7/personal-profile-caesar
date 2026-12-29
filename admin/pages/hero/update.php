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

  $id = $_GET['id'];

  $ambil = $conn->query("SELECT * FROM hero_section WHERE id = $id ");
  $data = $ambil->fetch_assoc();

  if (isset($_POST['submit'])) {
    if (update($_POST) > 0) {
      echo "<script>
      alert('Data berhasil diupdate!');
      document.location.href='index.php?page=hero';
      </script>";
    } else {
      echo "<script>
            alert('Data gagal diupdate!');
      </script>";
    }
  }
  ?>

  <form action="" method="post" class="panel needs-validation" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <input type="hidden" name="gambarlama" value=" <?= $data['gambar'] ?>">
    <div class="row g-3">
      <div class="col-md-12">
        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
        <input class="form-control" type="text" name="nama_lengkap" id="nama_lengkap" value="<?= $data['nama_lengkap'] ?>">
        <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
      </div>
      <img src="asset/hero/<?= $data['gambar'] ?>" alt="<?= $data['gambar'] ?>" style="width: 200px; height: auto;">
      <div class="col-md-12">
        <label for="gambar" class="form-label">Gambar Hero</label>
        <input class="form-control" type="file" name="gambar" id="gambar">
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