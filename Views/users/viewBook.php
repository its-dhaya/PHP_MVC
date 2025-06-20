<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Details</title>
  <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/form.css'>
</head>
<body>
<?php
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/users/Header.php')?>
  <div class="container">
    <div class="">
      <h1>User Information</h1>
    </div>
    <div class="insert-page">
    <form action="index.php?controller=user&action=submitBooking" method="post">
    <!-- <input type="hidden" name="slot_id" value="<?= $slot_id ?>" /> -->
    <label>User Name</label>
    <input type="text" name="user_name" required />

    <label>Phone Number</label>
    <input type="number" name="phone_number" required />

    <label>Number Plate</label>
    <input type="text" name="plate_number" required />
    <label>Slot ID</label>
    <input type="number" name="slot_id" value="<?= $_GET['slot_id']?>" readonly/>
    <button type="submit">Book</button>
    <button class="back-button" onclick="window.history.back(); return false;">Back</button>
    </form>
    </div>
  </div>
</body>
</html>
