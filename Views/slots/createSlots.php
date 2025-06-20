<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Insert Slot</title>
  <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/form.css'>
</head>
<body>
<?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Header.php')?>
  <div class="container">
    <div class="">
      <h1>Insert Slot Information</h1>
    </div>
    <div class="insert-page">
      <form action="index.php?controller=slots&action=store" method="post">
        <label>Building No (1 to 5)</label>
        <input type="number" name="building" placeholder="Enter the Building ID" required />

        <label>Slot Name (A1 to E2)</label>
        <input type="text" name="slot" placeholder="Enter the slot name" required />

        <label>Vehicle Type</label>
        <input type="text" name="vehicle" placeholder="Enter the Vehicle Type" required />

        <label>Price</label>
        <input type="number" name="price" placeholder="Enter the price" required />

        <label>Booked Status</label>
        <input type="text" name="status" placeholder="Enter the status" required />

        <label>Slot Size</label>
        <input type="text" name="slot_size" placeholder="Enter the Slot Size" required />

        <label>Location</label>
        <input type="text" name="location" placeholder="Enter the Location" required />

        <label>Security Level</label>
        <input type="text" name="security_level" placeholder="Enter the Security Level" required />
        <button type="submit">Insert</button>
        <button class="back-button" onclick="window.history.back(); return false;">Back</button>
      </form>
    </div>
  </div>
  <?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Footer.php')?>
</body>
</html>
