<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$title = "View Records";
require_once './includes/header.php';
require_once './db/con.php';

// Fetch all records
$sql = "SELECT * FROM Lab8_info";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
  <h2 class="mb-3 text-center">Client Records</h2>

  <table class="table table-bordered table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Client ID</th>
        <th>Email</th>
        <th>Address</th>
        <th>City</th>
        <th>Province</th>
        <th>Postal Code</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['client_id']}</td>
                      <td>{$row['email']}</td>
                      <td>{$row['address']}</td>
                      <td>{$row['city']}</td>
                      <td>{$row['province']}</td>
                      <td>{$row['postalcode']}</td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='6' class='text-center'>No records found.</td></tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<?php
require_once './includes/footer.php';
?>
