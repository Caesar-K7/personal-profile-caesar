<?php $about = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM about_section ORDER BY id DESC LIMIT 1")); ?>
<section id="about" class="about section">
    <div class="container" data-aos="fade-up">
        <?php if ($about) : ?>
            <div class="row gy-4">
                <div class="col-md-4">
                    <img src="asset/about/<?= $about['gambar'] ?>" class="img-fluid" alt="<?= $about['gambar'] ?>">
                </div>
                <div class="col-md-8 about-me">
                    <h4><?= $about['judul'] ?></h4>
                    <p><?= $about['deskripsi'] ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section><!-- /About Section -->