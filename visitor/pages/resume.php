<section id="resume" class="resume section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Resume</h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6" data-aos="fade-up">
                <h3 class="resume-title">Education</h3>
                <?php $data = mysqli_query($conn, "SELECT * FROM education_section ORDER BY tahun_mulai DESC"); ?>
                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                    <div class="resume-item">
                        <h4><?= $row['judul'] ?></h4>
                        <h5><?= $row['tahun_mulai'] ?> - <?= $row['tahun_selesai'] ?></h5>
                        <p><em><?= $row['institusi'] ?></em></p>
                        <p><?= nl2br($row['deskripsi']) ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="col-lg-6" data-aos="fade-up">
                <h3 class="resume-title">Experience</h3>
                <?php $data = mysqli_query($conn, "SELECT * FROM experience_section ORDER BY tahun_mulai DESC"); ?>
                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                    <div class="resume-item">
                        <h4><?= $row['judul'] ?></h4>
                        <h5><?= $row['tahun_mulai'] ?> - <?= $row['tahun_selesai'] ?></h5>
                        <p><em><?= $row['lokasi'] ?></em></p>
                        <p><?= nl2br($row['deskripsi']) ?></p>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>