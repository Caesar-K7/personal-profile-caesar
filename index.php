<?php include 'admin/database/connection.php'; ?>
<!DOCTYPE html>
<html lang="en">

<!-- Head HTML -->
<?php include 'visitor/partials/head.php'?>

<body class="index-page">

    <!-- Header Components -->
    <?php include 'visitor/components/header.php' ?>

    <main class="main">

        <!-- Hero Section -->
        <?php  include 'visitor/pages/hero.php'?>
        
        <!-- About Section -->
        <?php include 'visitor/pages/about.php' ?>

        <!-- Resume Section -->
        <?php include 'visitor/pages/resume.php' ?>

        <!-- Portfolio Section -->
        <?php include 'visitor/pages/portofolio.php'?>

        <!-- Contact Section -->
        <?php include 'visitor/pages/contact.php' ?>

    </main>

    <!-- Footer Components -->
    <?php include 'visitor/components/footer.php' ?>
    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- script HTML -->
    <?php include 'visitor/partials/script.php' ?>

</body>

</html>