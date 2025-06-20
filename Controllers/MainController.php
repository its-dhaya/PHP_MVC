<?php
class MainController {
  public function main() {
    if (!isset($_GET['controller']) && !isset($_GET['action'])) {
      header('Location: index.php?controller=role&action=role');
    }
    $contName = $_GET['controller'] ?? 'role';
    $action = $_GET['action'] ?? 'role';
    if (isset($_GET['controller'])) {
      $contFile = './Controllers/' . $contName . '_cont.php';
      if (file_exists($contFile)) {
        require_once $contFile;
        $className = $contName . 'Controller';
        if (class_exists($className)) {
          $controller = new $className();
          if (method_exists($controller, $action)) {
            $id = $_GET['slot_id'] ?? $_GET['admin_id'] ?? '';
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
              if ($id !== null) {
                $controller->$action($id, $_POST);
              } else {
                $controller->$action($_POST);
                }
              } else {
                if ($id !== null) {
                  $controller->$action($id);
                } else {
                  $controller->$action();
                }
              }
            } else {
              echo 'no method';
            }
          } else {
            echo 'no class';
          }
        } else {
          echo 'no file';
        }
     }
  }
}
?>
