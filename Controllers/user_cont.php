<?php
// require_once __DIR__.'/../Models/user_mod.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/user_mod.php');

class UserController{
  private $model;

  public function __construct(){
    $this->model=new UserModel();
  }
  
  //List page
  public function list(){
    $slots = $this->model->listSlots();
    require_once __DIR__.'/../Views/users/listSlots.php';
  }

  //Book slot
  // public function book($slot_id){
  //   $this->model->bookSlot($slot_id);
  //   header('Location:index.php?controller=user&action=list');
  // }

  public function viewBook(){
    // $slot_id = $_GET['slot_id'] ?? '';
    // $slots = $this->model->listBy($slot_id);
    load('Views/users/viewBook.php');
  }

  public function submitBooking($id,$data){
    $this->model->details(
      $data['user_name'],
      $data['phone_number'],
      $data['plate_number'],
      $data['slot_id']
    );
    $this->model->bookSlot($data['slot_id']);
    header('Location:index.php?controller=user&action=list');
  }
}
?>