<?php
// koneksi ke database
$host = "localhost";
$user = "root";      // sesuaikan username mysql
$pass = "";          // sesuaikan password mysql
$db   = "food_website";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ambil data dari form
$name     = $_POST['name'];
$email    = $_POST['email'];
$phone    = $_POST['phone'];
$quantity = $_POST['quantity'];
$food     = $_POST['food'];
$address  = $_POST['address'];

// masukkan ke database
$sql = "INSERT INTO orders (name, email, phone, quantity, food, address) 
        VALUES ('$name', '$email', '$phone', '$quantity', '$food', '$address')";

if ($conn->query($sql) === TRUE) {
    echo "Order berhasil!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
