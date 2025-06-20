<?php
function load($path) {
  $fullPath = dirname(__DIR__) . '/' . $path;
  
  if (file_exists($fullPath)) {
    require_once $fullPath;
  } else {
    die("File not found: $fullPath");
  }
}
