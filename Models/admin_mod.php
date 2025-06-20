<?php
// require_once __DIR__ .'/../Config/DBConnect.php';
// require_once __DIR__ .'/../Models/BaseModel.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/BaseModel.php');

class AdminModel extends BaseModel{

  public function adminLogin($name,$pass){
    // $query = $this->conn->prepare("select admin_id, name, password from admin where name = :name and password = :pass");
    // $query->bindParam(':name',$name);
    // $query->bindParam(':pass',$pass);
    // $query->execute();
    // $admin = $query->fetch(PDO::FETCH_ASSOC);
    // return $admin;
    $result =  $this->select([
      'columns' => ['admin_id, name, password'],
      'table' => 'admin',
      'where' => [
        'name' => $name,
        'password' => $pass
      ]
      ]);
      return $result[0] ?? null;
  }

  // select b.user_name, b.phone_number, b.plate_number, s.slot_name, s.vehicle_type, s.status from bookings b join slots s on b.slot_id = s.slot_id;
  public function showBookings(){
    return $this->select([
      'columns' => ['b.user_name', 'b.phone_number', 'b.plate_number', 's.slot_name', 's.vehicle_type', 's.status'],
      'table' => 'bookings b',
      'joins' => [
        [
        'table' => 'slots s',
        'on' => 'b.slot_id = s.slot_id',
        'type' => 'inner'
      ]
      ]
    ]);
  }
}
?>