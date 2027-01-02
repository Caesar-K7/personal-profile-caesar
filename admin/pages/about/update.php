<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Edit Data</p>
                <h1 class="h3 mb-1">About Section</h1>
                <p class="text-muted mb-0">Form edit data untuk about section</p>
            </div>
        </div>
        <a class="btn btn-primary btn-md" href="index.php?page=about">Kembali</a>
    </div>

    <?php
    require 'function/AboutFunction.php';

    $id = $_GET['id'];

    $ambil = $conn->query("SELECT * FROM about_section WHERE id = $id ");
    $data = $ambil->fetch_assoc();

    if (isset($_POST['submit'])) {
        if (update($_POST) > 0) {
            echo "<script>
      alert('Data berhasil diupdate!');
      document.location.href='index.php?page=about';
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
                <label for="judul" class="form-label">Judul</label>
                <input class="form-control" type="text" name="judul" id="judul" value="<?= $data['judul'] ?>">
            </div>
            <img src="../asset/about/<?= $data['gambar'] ?>" alt="<?= $data['gambar'] ?>" style="width: 200px; height: auto;">

            <div class="col-md-12">
                <label for="gambar" class="form-label">Gambar About</label>
                <input class="form-control" type="file" name="gambar" id="gambar" value="<?= $data['gambar'] ?>">
            </div>
            <div class="col-12">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" required><?= $data['deskripsi'] ?></textarea>
                <div class="invalid-feedback">Deskripsi wajib diinput.</div>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-4">
            <button class="btn btn-primary" type="submit" name="submit">
                <i class="bi bi-send" aria-hidden="true"></i> Submit Form
            </button>
        </div>
    </form>