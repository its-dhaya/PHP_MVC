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
            <h1>Slots Details</h1>
        </div>
        <div class = "bookings">
            <a href="index.php?controller=admin&action=bookings">
                <button>Bookings</button>
            </a>
        </div>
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
                                <div class="update">
                                    <a href="index.php?controller=slots&action=update&slot_id=<?= $slot['slot_id'] ?>">
                                        <button>Update</button>
                                    </a>
                                </div>
                                <div class="delete">
                                    <a href="index.php?controller=slots&action=delete&slot_id=<?= $slot['slot_id'] ?>">
                                        <button>Delete</button>
                                    </a>
                                </div>
                                
                                
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="insert">
                <a href="index.php?controller=slots&action=create">
                    <button>Insert</button>
                </a>
            </div>
        </div>
    <?php } else { ?>
        <p>No data available.</p>
    <?php } ?>
</div>
<?php 
    require_once __DIR__ .'/../../Config/FilePath.php';
    load('Views/Home/Footer.php')?>
</body>
</html>