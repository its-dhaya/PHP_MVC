<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/slots.css'>
  <title>Document</title>
</head>
<?php
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/users/Header.php')?>
<body>
<div class="container">
    <div class="dash">
        <div class="text">
            <h1>Available Slots</h1>
        </div>
        <!-- <div>
            <a href="index.php?controller=slots&action=update&id=<?= $slot['slot_id'] ?>">
                <button>Bookings Dashboard</button>
            </a>
        </div> -->
        <!-- <div>
            <a href="logout.php">
                <button>Logout</button>
            </a>
        </div> -->
    </div>

    <?php if (!empty($slots)) { ?>
        <div class="slots">
            <table>
                <thead>
                    <tr>
                        <th>Building No</th>
                        <th>Slot Name</th>
                        <th>Vehicle Type</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Slot Size</th>
                        <th>Location</th>
                        <th>Security Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($slots as $slot) { ?>
                        <tr>
                            <td><?php echo $slot['build_id']; ?></td>
                            <td><?php echo $slot['slot_name']; ?></td>
                            <td><?php echo $slot['vehicle_type']; ?></td>
                            <td><?php echo $slot['price']; ?></td>
                            <td><?php echo $slot['status']; ?></td>
                            <td><?php echo $slot['slot_size']; ?></td>
                            <td><?php echo $slot['location']; ?></td>
                            <td><?php echo $slot['security_level']; ?></td>
                            <td>
                                <a href="index.php?controller=user&action=viewBook&slot_id=<?= $slot['slot_id'] ?>">
                                    <button>Book</button>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p>No data available.</p>
    <?php } ?>
</div>

</body>
</html>