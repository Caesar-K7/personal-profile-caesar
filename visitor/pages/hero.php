<section id="hero" class="hero section dark-background">
<?php $hero = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM hero_section ORDER BY id DESC LIMIT 1")); ?>
<section id="hero" class="hero section dark-background">
    <?php if ($hero) : ?>
        <img src="asset/hero/<?= $hero['gambar'] ?>" alt="" data-aos="fade-in">
    <?php endif; ?>
    <div class="container d-flex flex-column align-items-center justify-content-center text-center" data-aos="fade-up" data-aos-delay="100">
        <h2><?= $hero['nama_lengkap'] ?? '' ?></h2>
        <p><span class="typed" data-typed-items="Designer, Developer, Freelancer"></span></p>
    </div>
</section>
</section><!-- /Hero Section -->