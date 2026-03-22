<?php $title = "Home"; require_once './includes/header.php'; ?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-8">
      <form method="post" action="receive.php">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" class="form-control" name="address" required>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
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
          <div class="col-md-2 mb-3">
            <label class="form-label">Area Code</label>
            <input type="text" class="form-control" name="postal_code" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>

  <div class="row justify-content-center mt-3">
    <div class="col-8">
      <a href="viewrecords.php" class="btn btn-info w-100">View Records</a>
    </div>
  </div>

  <div class="row justify-content-center mt-3">
    <div class="col-2">
      <input type="text" id="deleteId" class="form-control" placeholder="Primary Key" style="background-color: lightgreen;">
    </div>
    <div class="col-6">
      <button onclick="window.location.href='delete.php?id='+document.getElementById('deleteId').value" class="btn btn-danger w-100">To delete a record, click this button</button>
    </div>
  </div>
</div>

<?php require_once './includes/footer.php'; ?>
