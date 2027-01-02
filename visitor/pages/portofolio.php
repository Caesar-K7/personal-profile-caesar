<section id="portfolio" class="portfolio section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
    </div>
    <div class="container">
        <div class="row gy-4">
            <?php $data = mysqli_query($conn, "SELECT * FROM portfolio_section ORDER BY id DESC"); ?>
            <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                <div class="col-lg-4 col-md-6 portfolio-item">
                    <img src="asset/portfolio/<?= $row['gambar'] ?>" class="img-fluid" alt="<?= $row['judul'] ?>">
                    <div class="portfolio-info">
                        <h4><?= $row['judul'] ?></h4>
                        <p><?= $row['deskripsi'] ?></p>
                        <a href="asset/portfolio/<?= $row['gambar'] ?>" title="<?= $row['judul'] ?>" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>