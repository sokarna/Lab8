<?php
$title = "Form Page";
require_once './includes/header.php';
?>

<style>
  body {
    background-color: #f8f9fa;
  }
  .btn-custom {
    width: 100%;
    border-radius: 6px;
    font-weight: 500;
  }
  .view-btn {
    background-color: #2ac6ed;
    color: #000;
  }
  .delete-row {
    display: flex;
    gap: 0;
    width: 100%;
  }
  .delete-label {
    background-color: #d4edb3;
    padding: 10px;
    width: 30%;
    text-align: center;
    border-top-left-radius: 6px;
    border-bottom-left-radius: 6px;
    font-weight: 500;
  }
  .delete-btn {
    background-color: #dc3545;
    color: white;
    border: none;
    width: 70%;
    border-top-right-radius: 6px;
    border-bottom-right-radius: 6px;
    font-weight: 500;
  }
  .delete-btn:hover {
    background-color: #b02a37;
  }
</style>

<div class="container mt-5">
  <h2 class="text-center mb-4">Client Information Form</h2>

  <form method="post" action="receive.php" class="border p-4 bg-white rounded shadow-sm">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input type="text" class="form-control" name="address" required>
    </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">City</label>
        <input type="text" class="form-control" name="city" required>
      </div>

      <div class="col-md-4 mb-3">
        <label class="form-label">Province</label>
        <select class="form-select" name="province" required>
          <option value="" disabled selected>Choose...</option>
          <option>Alberta</option>
          <option>British Columbia</option>
          <option>Manitoba</option>
          <option>New Brunswick</option>
          <option>Newfoundland and Labrador</option>
          <option>Northwest Territories</option>
          <option>Nova Scotia</option>
          <option>Nunavut</option>
          <option>Ontario</option>
          <option>Prince Edward Island</option>
          <option>Quebec</option>
          <option>Saskatchewan</option>
          <option>Yukon</option>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label class="form-label">Area Code</label>
        <input type="text" class="form-control" name="postalcode" required>
      </div>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>

  <div class="mt-4">
    <a href="viewrecords.php" class="btn btn-custom view-btn">View Records</a>
  </div>

  <div class="mt-3">
    <form method="get" action="delete.php" class="delete-row">
      <input type="text" name="client_id" class="form-control delete-label" placeholder="Primary Key" required>
      <button type="submit" class="delete-btn">To delete a record, click this button</button>
    </form>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>
