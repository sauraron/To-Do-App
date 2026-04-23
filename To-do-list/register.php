<?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $password);

    if($stmt->execute()){
        header("Location: login.php");
        exit();
    } else {
        $error = "Username already taken.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center vh-100 bg-light">

<form method="POST" class="card p-4 shadow" style="width:350px;">
<h3 class="text-center">Register</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-primary w-100">Register</button>
<a href="login.php" class="text-center mt-2 d-block">Login</a>
</form>

</body>
</html>