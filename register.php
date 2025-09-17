<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Form</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg p-4">
    <h3 class="mb-4 text-center text-primary">Register Account</h3>
    <form action="process.php" method="post" class="row g-3">';

// Username
echo '<div class="col-12">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="username" id="username" required>
      </div>';

// Password
echo '<div class="col-12">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" id="password" required>
      </div>';

// Age slider
echo '<div class="col-12">
        <label for="age" class="form-label">Age: <span id="ageValue" class="fw-bold text-danger">55</span></label>
        <input type="range" class="form-range" min="1" max="100" value="55" name="age" id="age"
               oninput="ageValue.innerText=this.value">
      </div>';

// Hobby (scrollable checkbox list)
echo '<div class="col-12">
        <label class="form-label">Hobby</label>
        <div class="border rounded p-2" style="max-height:150px; overflow-y:auto;">';

$hobbies = ["Thể thao","Âm nhạc","Nghệ thuật","Đọc sách","Du lịch","Chơi game","Ẩm thực","Chụp ảnh"];
foreach ($hobbies as $h) {
  echo '<div class="form-check">
          <input class="form-check-input" type="checkbox" name="hobby[]" value="'.$h.'" id="'.$h.'">
          <label class="form-check-label" for="'.$h.'">'.$h.'</label>
        </div>';
}
echo '  </div>
      </div>';

// Country dropdown
echo '<div class="col-12">
        <label for="country" class="form-label">Country</label>
        <select class="form-select" name="country" id="country" required>
          <option value="">--Select--</option>
          <option value="Vietnam">Vietnam</option>
          <option value="USA">USA</option>
          <option value="Japan">Japan</option>
          <option value="Korea">Korea</option>
          <option value="France">France</option>
        </select>
      </div>';

// Buttons
echo '<div class="col-12 d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="button" class="btn btn-outline-danger" onclick="document.body.innerHTML=\'\'">Cancel</button>
      </div>';

echo '</form>
  </div>
</div>

</body>
</html>';
?>
