<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Role</title>
    <link rel='stylesheet' type='text/css' href='/Parking_App_MVC/assets/css/admin.css'>
  </head>
  <body>
    <div class="container">
      <div class="form-page">
        <form action="index.php?controller=admin&action=login" method="post">
          <h1>Admin login</h1>
          <input type="text" name="aname" placeholder="Enter your name"  required/>
          <input type="password" name="apass" placeholder="Enter your password" required/>
          <button type="submit">Login</button>
        </form>
      </div>
    </div>
  </body>
</html>
