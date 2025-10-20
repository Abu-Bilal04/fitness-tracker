<?php
session_start();
include('db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch workout data grouped by exercise
$sql = "SELECT exercise, SUM(reps) AS total_reps 
        FROM workouts 
        WHERE user_id = $user_id 
        GROUP BY exercise";
$result = $conn->query($sql);

$exercises = [];
$totals = [];

while ($row = $result->fetch_assoc()) {
    $exercises[] = $row['exercise'];
    $totals[] = $row['total_reps'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Progress | Workout Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background: linear-gradient(135deg, #ffecd2, #fcb69f);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .card {
      background: rgba(255,255,255,0.25);
      backdrop-filter: blur(15px);
      border-radius: 25px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      padding: 30px;
      width: 90%;
      max-width: 800px;
      animation: slideUp 0.8s ease-in-out;
    }
    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    canvas {
      width: 100%;
      height: 400px;
    }
    .btn-primary {
      border-radius: 30px;
      background-color: #0077b6;
      border: none;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: scale(1.05);
      background-color: #023e8a;
    }
    a.back-link {
      color: #023e8a;
      text-decoration: none;
      font-weight: 500;
    }
    a.back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="card">
  <h3 class="text-center text-dark fw-bold mb-3">📈 Your Workout Progress</h3>

  <?php if (!empty($exercises)): ?>
    <canvas id="progressChart"></canvas>
  <?php else: ?>
    <p class="text-center text-muted">No data yet. <a href="log_workout.php" class="text-primary">Log some workouts!</a></p>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-primary">← Back to Dashboard</a>
  </div>
</div>

<script>
  const ctx = document.getElementById('progressChart');

  const progressChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?php echo json_encode($exercises); ?>,
      datasets: [{
        label: 'Total Reps',
        data: <?php echo json_encode($totals); ?>,
        backgroundColor: [
          'rgba(0,119,182,0.8)',
          'rgba(255,111,97,0.8)',
          'rgba(144,224,239,0.8)'
        ],
        borderRadius: 10,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Total Repetitions per Exercise',
          color: '#333',
          font: { size: 18, weight: 'bold' }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 10 }
        }
      }
    }
  });
</script>

</body>
</html>
