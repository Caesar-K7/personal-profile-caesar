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
        switch($page){
          case 'dashboard':
            include 'pages/dashboard.php';
            break;
          case 'hero':
            include 'pages/hero/hero.php';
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