<?php
session_start();
include('db_connect.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $exercise = $_POST['exercise'];
    $reps = $_POST['reps'];
    $date = $_POST['date'];

    if (!empty($exercise) && !empty($reps) && !empty($date)) {
        $stmt = $conn->prepare("INSERT INTO workouts (exercise, reps, date, user_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sisi", $exercise, $reps, $date, $user_id);

        if ($stmt->execute()) {
            $success = "Workout logged successfully!";
        } else {
            $error = "Error saving workout. Please try again.";
        }
    } else {
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Workout | Workout Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .card {
      width: 26rem;
      border-radius: 20px;
      background: rgba(255,255,255,0.2);
      backdrop-filter: blur(15px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      color: #333;
      animation: slideUp 0.8s ease-in-out;
    }
    @keyframes slideUp {
      from { transform: translateY(30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .btn-primary {
      border-radius: 30px;
      background-color: #0077b6;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: scale(1.05);
      background-color: #023e8a;
    }
    a.back-link {
      color: #023e8a;
      font-weight: 500;
      text-decoration: none;
    }
    a.back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="card p-4">
  <h3 class="text-center mb-3 text-dark fw-bold">📝 Log Workout</h3>

  <?php if($success): ?>
    <div class="alert alert-success text-center"><?php echo $success; ?></div>
  <?php elseif($error): ?>
    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="mb-3">
      <label for="exercise" class="form-label">Exercise Type</label>
      <select name="exercise" id="exercise" class="form-select" required>
        <option value="">-- Select Exercise --</option>
        <option value="Push-up">Push-up</option>
        <option value="Sit-up">Sit-up</option>
        <option value="Squat">Squat</option>
      </select>
    </div>

    <div class="mb-3">
      <label for="reps" class="form-label">Number of Reps</label>
      <input type="number" class="form-control" name="reps" id="reps" placeholder="e.g. 20" required>
    </div>

    <div class="mb-3">
      <label for="date" class="form-label">Date</label>
      <input type="date" class="form-control" name="date" id="date" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Save Workout</button>
  </form>

  <div class="text-center mt-3">
    <a href="index.php" class="back-link">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
