<?php
// require_once __DIR__.'/../Models/admin_mod.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/admin_mod.php');

class AdminController{
  private $model;

  public function __construct(){
    $this->model=new AdminModel();
  }

  public function login() {
    // require_once __DIR__.'/../Views/admins/adminLogin.php';
    load('Views/admins/adminLogin.php');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $name = trim($_POST['aname'] ?? '');
      $pass = trim($_POST['apass'] ?? '');
      $admin = $this->model->adminLogin($name,$pass);
      session_start();
      if (!empty($admin)) {
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: index.php?controller=slots&action=list');
      } else {
        echo 'login failed';
        print_r($admin);
      }
    }
  }

  public function logout() {
    session_start();
    session_unset();
    session_destroy();
    // echo __FILE__;
    header('Location: index.php?controller=role&action=role');
    exit;
} 

  public function bookings(){
    $bookings = $this->model->showBookings();
    require_once __DIR__.'/../Views/admins/slotBookings.php';
  }
}
?>