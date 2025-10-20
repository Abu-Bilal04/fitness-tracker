<?php
session_start();
include('db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch total workouts and total reps
$totalWorkouts = 0;
$totalReps = 0;

$sql = "SELECT COUNT(*) AS total, SUM(reps) AS reps FROM workouts WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $totalWorkouts = $row['total'] ?? 0;
    $totalReps = $row['reps'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Workout Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #56CCF2, #2F80ED);
      color: white;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    nav {
      background-color: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }
    .card {
      border-radius: 20px;
      background: rgba(255,255,255,0.15);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      color: white;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .btn-logout {
      background-color: #e63946;
      border: none;
      border-radius: 30px;
      transition: all 0.3s ease;
    }
    .btn-logout:hover {
      background-color: #d62828;
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark p-3">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🏋️ Workout Tracker</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link text-white" href="log_workout.php">Log Workout</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="history.php">History</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="progress.php">Progress</a></li>
        <li class="nav-item"><a href="logout.php" class="btn btn-logout ms-2">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Dashboard Content -->
<div class="container mt-5">
  <div class="text-center mb-5">
    <h2>Welcome back, <span class="fw-bold"><?php echo htmlspecialchars($username); ?></span>! 👋</h2>
    <p class="lead">Track your progress and stay consistent!</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-4 mb-3">
      <div class="card p-4 text-center">
        <h4>Total Workouts</h4>
        <h2 class="fw-bold"><?php echo $totalWorkouts; ?></h2>
      </div>
    </div>
    <div class="col-md-4 mb-3">
      <div class="card p-4 text-center">
        <h4>Total Reps</h4>
        <h2 class="fw-bold"><?php echo $totalReps; ?></h2>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="log_workout.php" class="btn btn-light btn-lg rounded-pill shadow-sm px-4 py-2" 
       style="transition: all 0.3s ease; font-weight: 500;">
      ➕ Log New Workout
    </a>
  </div>
</div>

</body>
</html>
