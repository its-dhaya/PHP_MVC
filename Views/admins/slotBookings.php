<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/slots.css'>
  <title>Document</title>
</head>
<body>
<?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Header.php')?>
<div class="container">
    <div class="dash">
        <div class="text">
            <h1>Booking Details</h1>
        </div>
        <!-- <div class = "bookings">
            <a href="index.php?controller=admin&action=update">
                <button>Bookings</button>
            </a>
        </div> -->
        <!-- <div>
            <a href="logout.php">
                <button>Logout</button>
            </a>
        </div> -->
    </div>
    <?php if (!empty($bookings)) { ?>
        <div class="slots">
            <table>
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Phone Number</th>
                        <th>Plate Number</th>
                        <th>Slot Name</th>
                        <th>Vehicle Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking) { ?>
                        <tr>
                            <td><?php echo $booking['user_name']; ?></td>
                            <td><?php echo $booking['phone_number']; ?></td>
                            <td><?php echo $booking['plate_number']; ?></td>
                            <td><?php echo $booking['slot_name']; ?></td>
                            <td><?php echo $booking['vehicle_type']; ?></td>
                            <td><?php echo $booking['status']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>No data available.</p>
    <?php } ?>
    <div class="button-container">
  <button class="back-booking" onclick="window.history.back(); return false;">Back</button>
</div>
</div>
</body>
</html>