<?php
session_start();
include('db_connect.php');

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM workouts WHERE id = $id AND user_id = $user_id");
}

// Fetch user workouts
$result = $conn->query("SELECT * FROM workouts WHERE user_id = $user_id ORDER BY date DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Workout History | Workout Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #84fab0, #8fd3f4);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 10px;
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .container {
      max-width: 900px;
      background: rgba(255,255,255,0.25);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      padding: 30px;
      animation: slideUp 0.8s ease;
    }
    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    table {
      border-radius: 10px;
      overflow: hidden;
    }
    thead {
      background-color: #0077b6;
      color: white;
    }
    tbody tr {
      transition: background-color 0.3s;
    }
    tbody tr:hover {
      background-color: rgba(0,119,182,0.1);
    }
    .btn-danger {
      border-radius: 20px;
      background-color: #e63946;
      border: none;
      transition: transform 0.2s;
    }
    .btn-danger:hover {
      transform: scale(1.05);
      background-color: #d62828;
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

<div class="container">
  <h3 class="text-center mb-4 text-dark fw-bold">📜 Workout History</h3>

  <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-striped table-bordered align-middle">
        <thead>
          <tr class="text-center">
            <th>#</th>
            <th>Exercise</th>
            <th>Reps</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i = 1;
          while ($row = $result->fetch_assoc()): 
          ?>
          <tr class="text-center">
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['exercise']); ?></td>
            <td><?php echo htmlspecialchars($row['reps']); ?></td>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
            <td>
              <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this workout?');">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-center text-muted">No workouts logged yet. <a href="log_workout.php" class="text-primary">Log one now!</a></p>
  <?php endif; ?>

  <div class="text-center mt-3">
    <a href="index.php" class="back-link">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
