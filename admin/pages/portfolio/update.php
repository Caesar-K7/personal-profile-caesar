<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Edit Data</p>
                <h1 class="h3 mb-1">Portfolio Section</h1>
                <p class="text-muted mb-0">Form edit data untuk portfolio section</p>
            </div>
        </div>
    </div>
    <div class="col-12">
        <?php
        require 'function/PortfolioFunction.php';

        $id = $_GET['id'];

        $ambil = $conn->query("SELECT * FROM portfolio_section WHERE id = $id ");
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
        <form action="" method="post" class="panel needs-validation" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <input type="hidden" name="gambarlama" value=" <?= $data['gambar'] ?>">
            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i><span>Form Portofolio</span></h2>
                    <p class="text-muted mb-0">Isi data portfolio dengan benar.</p>
                </div>
            </div>
            <div class="col-md-12">
                <label for="judul" class="form-label">Judul</label>
                <input class="form-control" type="text" name="judul" id="judul" value="<?= $data['judul'] ?>">
            </div>

            <img src="../asset/portfolio/<?= $data['gambar'] ?>" alt="<?= $data['gambar'] ?>" style="width: 200px; height: auto;">

            <div class="col-md-12">
                <label for="gambar" class="form-label">Gambar About</label>
                <input class="form-control" type="file" name="gambar" id="gambar" value="<?= $data['gambar'] ?>">
            </div>
            <div class="col-md-12">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <input class="form-control" type="text" name="deskripsi" id="deskripsi" value="<?= $data['deskripsi'] ?>">
            </div>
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