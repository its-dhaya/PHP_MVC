<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/form.css'>
  <title>Update Slot</title>
</head>
<body>
<?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Header.php')?>
  <div class="container">
    <h1>Update Slot Information</h1>
    <div class="insert-page">
      <form action="index.php?controller=slots&action=update&slot_id=<?= $slot['slot_id']?> "  method="post">
      <input type="hidden" name="id" value="<?= $slot['id'] ?? '' ?>">
        <label>Building No(1 to 5)</label>  
        <input type="number" name="building" value="<?= $slot['build_id']?>" />
        <label>Slot Name(A1 to E2)</label>
        <input type="text" name="slot" value="<?= $slot['slot_name'] ?>" />
        <label>Vehicle Type</label>
        <input type="text" name="vehicle" value="<?= $slot['vehicle_type'] ?>" />
        <label>Price</label>
        <input type="number" name="price" value="<?= $slot['price'] ?>" />
        <label>Booked Status</label>
        <input type="text" name="status" value="<?= $slot['status'] ?>" />
        <label>Slot Size</label>
        <input type="text" name="slot_size" value="<?= $slot['slot_size'] ?>" />
        <label>Location</label>
        <input type="text" name="location" value="<?=  $slot['location'] ?>" />
        <label>Security Level</label>
        <input type="text" name="security_level" value="<?= $slot['security_level'] ?>" />
        <button type="submit">Update</button>
        <button class="back-button" onclick="window.history.back(); return false;">Back</button>
      </form>
    </div>
  </div>
  <?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Footer.php')?>
</body>
</html>
