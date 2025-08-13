<?php
session_start();

// Dummy user
$dummy_users = [
  "guru" => "password123",
  "siswa" => "siswa123",
  "admin" => "admin123",
  "azzam" => "ganteng"
];

// Ambil input
$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

// Cek login
if (isset($dummy_users[$username]) && $dummy_users[$username] === $password) {
  $_SESSION["user"] = $username;
  header("Location: welcome.php");
  exit;
} else {
  header("Location: form.php?error=1");
  exit;
}
