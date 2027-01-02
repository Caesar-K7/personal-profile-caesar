<?php
  session_start();

// Proteksi halan jika sudah login maka tidak bisa kembali ke halaman login lagi
if (!isset($_SESSION['login'])) {
  header("Location:pages/login");
  exit();
}
include 'database/connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<!-- partial head -->
<?php include 'partial/head.php' ?>

<body>
  <div class="admin-shell">
    <!-- components sidebar -->
    <?php include 'components/sidebar.php' ?>

    <div class="admin-main">
      <!-- components header -->
      <?php include 'components/header.php' ?>

      <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        switch ($page) {
          case 'dashboard':
            include 'pages/dashboard.php';
            break;
          case 'hero':
            include 'pages/hero/hero.php';
            break;
          case 'hero-tambah':
            include 'pages/hero/tambah.php';
            break;
          case 'hero-update':
            include 'pages/hero/update.php';
            break;
          case 'about':
            include 'pages/about/about.php';
            break;
          case 'about-tambah':
            include 'pages/about/tambah.php';
            break;
          case 'about-update':
            include 'pages/about/update.php';
            break;
          case 'education':
            include 'pages/education/education.php';
            break;
          case 'education-tambah':
            include 'pages/education/tambah.php';
            break;
          case 'education-update':
            include 'pages/education/update.php';
            break;
          case 'experience':
            include 'pages/experience/experience.php';
            break;
          case 'experience-tambah':
            include 'pages/experience/tambah.php';
            break;
          case 'experience-update':
            include 'pages/experience/update.php';
            break;
          case 'portfolio':
            include 'pages/portfolio/portfolio.php';
            break;
          case 'portfolio-tambah':
            include 'pages/portfolio/tambah.php';
            break;
          case 'portfolio-update':
            include 'pages/portfolio/update.php';
            break;
          case 'contact':
            include 'pages/contact/contact.php';
            break;
          default:
            include 'pages/dashboard.php';
            break;
        }

        ?>
      </main>

      <!-- components footer -->
      <?php include 'components/footer.php' ?>
    </div>
  </div>
  <!-- partial script -->
  <?php include 'partial/script.php' ?>
</body>

</html>