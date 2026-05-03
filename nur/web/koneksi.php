<?php
$conn = mysqli_connect("localhost", "root", "", "gym_db");

if (!$conn) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}
