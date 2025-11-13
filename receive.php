<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$title = "Received";
require_once './includes/header.php';
require_once './db/con.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $province = mysqli_real_escape_string($conn, $_POST['province']);
    $postal_code = mysqli_real_escape_string($conn, $_POST['postalcode']);

    $sql = "INSERT INTO Lab8_info (email, address, city, province, postalcode)
            VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

    if (mysqli_query($conn, $sql)) {
        echo "<div class='alert alert-success'>Record added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
require_once './includes/footer.php';
?>
