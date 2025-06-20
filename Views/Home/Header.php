<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="/Parking_App_MVC/assets/css/home.css">
</head>
<body>
  <form action ="index.php?controller=admin&action=logout" method="post">
  <header class="header">
    <div class="left-section">Admin Dashboard, </div>
    <div class="admin-name">
      Hello! <?php 
      session_start();
      echo $_SESSION['admin_name'];
      ?>
    </div>
    <div class="right-section">
      <button type="submit" class="logout-button">Logout</button>
    </div>
  </header>
</form>
</body>
</html>
