<?php
include './db/con.php';
$id = $_GET['client_id'];

$sql = "DELETE FROM Lab8_info WHERE client_id = $id";

if (mysqli_query($conn, $sql)) {
    echo "<h3 class='text-success text-center mt-4'>Record with ID $id deleted successfully!</h3>";
    echo '<div class="text-center"><a href="index.php" class="btn btn-primary mt-3">Back to Form</a></div>';
} else {
    echo "<h3 class='text-danger text-center mt-4'>Error deleting record: " . mysqli_error($conn) . "</h3>";
}
?>
