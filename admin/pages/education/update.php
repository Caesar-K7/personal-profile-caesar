<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Edit Data</p>
        <h1 class="h3 mb-1">Education Section</h1>
        <p class="text-muted mb-0">Form edit data untuk education section</p>
      </div>
    </div>
    <a class="btn btn-primary btn-md" href="index.php?page=education">Kembali</a>
  </div>

  <?php
  require 'function/EducationFunction.php';

  $id = (int) $_GET['id'];

  $ambil = $conn->query("SELECT * FROM education_section WHERE id = $id");
  $data = $ambil->fetch_assoc();

  if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); document.location.href='index.php?page=education';</script>";
    exit;
  }

  if (isset($_POST['submit'])) {
    if (update($_POST) > 0) {
      echo "<script>
      alert('Data berhasil diupdate!');
      document.location.href='index.php?page=education';
      </script>";
    } else {
      echo "<script>
      alert('Data gagal diupdate!');
      </script>";
    }
  }
  ?>

  <form action="" method="post" class="panel needs-validation">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">
    <div class="row g-3">
      <div class="col-md-6">
        <label for="judul" class="form-label">Judul</label>
        <input class="form-control" type="text" name="judul" id="judul" value="<?= $data['judul'] ?>" required>
      </div>
      <div class="col-md-6">
        <label for="institusi" class="form-label">Institusi</label>
        <input class="form-control" type="text" name="institusi" id="institusi" value="<?= $data['institusi'] ?>" required>
      </div>
      <div class="col-md-6">
        <label for="tahun_mulai" class="form-label">Tahun Mulai</label>
        <input class="form-control" type="number" name="tahun_mulai" id="tahun_mulai" min="1901" max="2155" value="<?= $data['tahun_mulai'] ?>" required>
      </div>
      <div class="col-md-6">
        <label for="tahun_selesai" class="form-label">Tahun Selesai</label>
        <input class="form-control" type="number" name="tahun_selesai" id="tahun_selesai" min="1901" max="2155" value="<?= $data['tahun_selesai'] ?>" required>
      </div>
      <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" required><?= $data['deskripsi'] ?></textarea>
      </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
      <button class="btn btn-primary" type="submit" name="submit">
        <i class="bi bi-send" aria-hidden="true"></i> Submit Form
      </button>
    </div>
  </form>
</div>