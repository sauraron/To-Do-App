<?php
include 'db.php';
include 'auth.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tasks = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>To-Do App</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<header class="bg-dark text-white p-3 d-flex justify-content-between">
<h4>My Tasks</h4>
<a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
</header>

<main class="container mt-4">

<form id="taskForm" class="card p-3 mb-3 shadow-sm">
<div class="input-group">
<input type="text" id="taskInput" class="form-control" placeholder="New task..." required>
<button class="btn btn-primary">Add</button>
</div>
</form>

<ul class="list-group" id="taskList">

<?php while($row = $tasks->fetch_assoc()): ?>
<li class="list-group-item d-flex justify-content-between align-items-center">
<span class="<?php echo $row['status']=='completed'?'text-decoration-line-through text-muted':''; ?>">
<?php echo htmlspecialchars($row['task']); ?>
</span>

<div>
<button class="btn btn-sm toggleBtn <?php echo $row['status']=='completed'?'btn-secondary':'btn-success'; ?>" data-id="<?php echo $row['id']; ?>">
<?php echo $row['status']=='completed'?'↺':'✔'; ?>
</button>

<button class="btn btn-danger btn-sm deleteBtn" data-id="<?php echo $row['id']; ?>">✖</button>
</div>
</li>
<?php endwhile; ?>

</ul>

</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>