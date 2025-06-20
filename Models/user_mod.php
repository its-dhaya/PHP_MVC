<?php
// require_once __DIR__ .'/../Config/DBConnect.php';
// require_once __DIR__ .'/../Models/BaseModel.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Models/BaseModel.php');

class UserModel extends BaseModel{

  //Available Slots
  public function listSlots(){
    // $query = $this->conn->prepare("select * from slots where status='Available'");
    // $query->execute();
    // return $query->fetchAll(PDO::FETCH_ASSOC);
    return $this->select([
      'columns' => '*',
      'table' => 'slots',
      'where' => [
        'status' => 'Available',
      ]
      ]);
  }

  public function listBy($slot_id){
    // $query=$this->conn->prepare('select slot_id, build_id, slot_name, vehicle_type, price, status, slot_size, location, security_level from slots where slot_id = :slot_id');
    // $query->bindParam(':slot_id',$slot_id);
    // $query->execute();
    // return $query->fetch(PDO::FETCH_ASSOC);
    $result = $this->select([
      'columns' => ['slot_id'],
      'table' => 'slots',
      'where' => [
        'slot_id' => $slot_id
      ]
    ]);
    return $result[0] ?? null;
  }

  public function details($user_name,$phone_number,$plate_number,$slot_id){
    return $this->insert([
      'table' => 'bookings',
      'columns' => ['user_name','phone_number','plate_number','slot_id'],
      'data' => [
        'user_name' => $user_name,
        'phone_number' => $phone_number,
        'plate_number' => $plate_number,
        'slot_id' => $slot_id
      ]
    ]);
  }

  //Book slots
  public function bookSlot($slot_id){
    // $query = $this->conn->prepare("update slots set status = 'Occupied' where slot_id = :slot_id");
    // $query->bindParam(':slot_id',$slot_id);
    // return $query->execute();
    return $this->update([
      'table' => 'slots',
      'data' => [
        'status' => 'Occupied'
      ],
      'where' => [
        'slot_id' => $slot_id
      ]
    ]);
  }
}