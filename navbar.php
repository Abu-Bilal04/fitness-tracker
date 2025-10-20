<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-light fixed-top glass-nav shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-dark" href="index.php">🏋️ Workout Tracker</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'log_workout.php' ? 'active' : ''; ?>" href="log_workout.php">Log Workout</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'history.php' ? 'active' : ''; ?>" href="history.php">History</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'progress.php' ? 'active' : ''; ?>" href="progress.php">Progress</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-danger fw-bold" href="logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  .glass-nav {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    border-radius: 0 0 20px 20px;
    transition: all 0.4s ease;
  }
  .nav-link {
    font-weight: 500;
    color: #023e8a !important;
    transition: all 0.3s ease;
    border-radius: 10px;
    padding: 8px 15px !important;
  }
  .nav-link:hover {
    background-color: rgba(2,62,138,0.1);
    transform: scale(1.05);
  }
  .nav-link.active {
    background-color: #0077b6;
    color: white !important;
    border-radius: 10px;
  }
  body {
    padding-top: 80px; /* to avoid navbar overlap */
  }
</style>
