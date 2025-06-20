<?php
// require_once __DIR__ .'/../Config/DBConnect.php';
require_once __DIR__ .'/../Config/FilePath.php';
load('Config/DBConnect.php');

class BaseModel extends DBConnect{
  public function __construct(){
    $this->conn = DBConnect::connect();
  }

  public function select($include){
    $columns = $include['columns'];
    if(is_array($columns)){
      $columns=implode(',',$columns);
    }
    $table = $include['table'];
    $where = $include['where'] ?? '';
    $joins = $include['joins'] ?? '';
    $query = "select $columns from $table";
    if(!empty($joins)){
      foreach($joins as $join){
        $joinTable = $join['table'];
        $on = $join['on'];
        $type = $join['type'] ?? 'inner';
        $query .= " $type join $joinTable on $on";
      }
    }
    if(!empty($where)){
      $conditions=[];
      foreach($where as $key=>$val){
        $conditions[]="$key = :$key";
      }
      $query .=" where ". implode(" and ",$conditions);
    }
    $stmt=$this->conn->prepare($query);
    if(!empty($where)){
      foreach($where as $key=>$val){
        $stmt->bindValue(":$key",$val);
      }
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function insert($include) {
    $table = $include['table'];
    $data = $include['data'];
    $columns = implode(',', array_keys($data));
    $placeholders = ':' . implode(',:', array_keys($data));
    $query = "insert into $table ($columns) values ($placeholders)";
    $stmt = $this->conn->prepare($query);
    foreach ($data as $key => $value) {
        $stmt->bindValue(":$key", $value);
    }
    return $stmt->execute();
}

public function update($include) {
  $table = $include['table'];
  $data = $include['data'];
  $where = $include['where'] ?? [];
  $setClauses = [];
  foreach ($data as $key => $val) {
      $setClauses[] = "$key = :set_$key";
  }
  $query = "update $table set " . implode(', ', $setClauses);
  if (!empty($where)) {
      $whereClauses = [];
      foreach ($where as $key => $val) {
          $whereClauses[] = "$key = :where_$key";
      }
      $query .= " where " . implode(' AND ', $whereClauses);
  }
  $stmt = $this->conn->prepare($query);
  foreach ($data as $key => $val) {
      $stmt->bindValue(":set_$key", $val);
  }
  foreach ($where as $key => $val) {
      $stmt->bindValue(":where_$key", $val);
  }
  return $stmt->execute();
}

public function delete($include){
  $table = $include['table'];
  $where = $include['where'] ?? '';
  $query = "delete from $table";
  if(!empty($where)){
    $conditions=[];
    foreach($where as $key=>$val){
      $conditions[]="$key = :$key";
    }
    $query .=" where ". implode(" and ",$conditions);
  }
  $stmt=$this->conn->prepare($query);
  if(!empty($where)){
    foreach($where as $key=>$val){
      $stmt->bindValue(":$key",$val);
    }
  }
  return $stmt->execute();
}
}
?>