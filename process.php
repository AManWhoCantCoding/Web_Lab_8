<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Information</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg p-4">
    <h3 class="mb-4 text-center text-success">User Information</h3>';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST["username"]);
    $password = htmlspecialchars($_POST["password"]);
    $age      = $_POST["age"];
    $country  = $_POST["country"];
    $hobbies  = isset($_POST["hobby"]) ? $_POST["hobby"] : [];

    // Hiển thị bằng bảng Bootstrap
    echo '<table class="table table-striped table-bordered">';
    echo '<tr><th>Username</th><td>'.$username.'</td></tr>';
    echo '<tr><th>Password</th><td>'.$password.'</td></tr>';
    echo '<tr><th>Age</th><td>'.$age.'</td></tr>';
    echo '<tr><th>Country</th><td>'.$country.'</td></tr>';
    echo '<tr><th>Hobbies</th><td>'.(empty($hobbies) ? "None" : implode(", ", $hobbies)).'</td></tr>';
    echo '</table>';
} else {
    echo '<div class="alert alert-danger">No data received!</div>';
}

echo '<div class="text-center mt-3">
        <a href="register.php" class="btn btn-secondary">Back</a>
      </div>
  </div>
</div>

</body>
</html>';
?>
