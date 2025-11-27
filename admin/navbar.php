<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Admin Panel</a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
      </ul>
      <span class="navbar-text text-white me-3">
        Admin: <?php echo $_SESSION['full_name']; ?>
      </span>
      <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>