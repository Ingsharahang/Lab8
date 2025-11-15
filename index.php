<?php include('includes/header.php'); ?>

<div class="container">

  <!-- Main Data Entry Form -->
  <form method="post" action="receive.php" class="row g-3">

    <!-- Email -->
    <div class="col-md-6">
      <label for="inputEmail4" class="form-label">Email</label>
      <input type="email" class="form-control" id="inputEmail4" name="email" required> 
    </div>

    <!-- Address -->
    <div class="col-12">
      <label for="inputAddress" class="form-label">Address</label>
      <input type="text" class="form-control" id="inputAddress" name="address" required>
    </div>

    <!-- City -->
    <div class="col-md-5">
      <label for="inputCity" class="form-label">City</label>
      <input type="text" class="form-control" id="inputCity" name="city" required>
    </div>

    <!-- Province -->
    <div class="col-md-4">
      <label for="inputState" class="form-label">Province</label>
      <select id="inputState" class="form-select" name="province" required>
        <option value="" disabled selected>Choose...</option>
        <option value="Alberta">Alberta</option>
        <option value="British Columbia">British Columbia</option>
        <option value="Manitoba">Manitoba</option>
        <option value="Newfoundland and Labrador">Newfoundland and Labrador</option>
        <option value="Northwest Territories">Northwest Territories</option>
        <option value="Nova Scotia">Nova Scotia</option>
        <option value="Nunavut">Nunavut</option>
        <option value="Ontario">Ontario</option>
        <option value="Prince Edward Island">Prince Edward Island</option>
        <option value="Quebec">Quebec</option>
        <option value="Saskatchewan">Saskatchewan</option>
        <option value="Yukon">Yukon</option>
      </select>
    </div>

    <div class="col-md-2"> 
      <label for="inputZip" class="form-label">Postal Code</label> 
      <input type="text" class="form-control" id="inputZip" name="postal_code" required> 
    </div>

    <div class="col-12">
      <button type="submit" class="btn btn-primary" style="background-color:#6c63ff; border:none;">Submit</button>
    </div>

  </form>

  <!-- View Record Button -->
<div class="row justify-content-center mt-4">
  <div class="col-md-8 text-center">
    <form method="post" action="viewrecords.php" id="viewForm">
      <input type="hidden" name="primary_key" id="viewRecordKey">
      <button type="submit" class="btn w-100" style="background-color:#00c8ff; color:black; font-weight:500;">
        View Records
      </button>
    </form>
  </div>
</div>

<script>
  // Copy whatever is typed in Primary Key box into the hidden field when View Records is clicked
  document.getElementById('viewForm').addEventListener('submit', function () {
    document.getElementById('viewRecordKey').value = document.getElementById('primaryKey').value;
  });
</script>


<div class="row justify-content-center mt-3">
  <div class="col-md-8 text-center" style="margin-top:-5px;">
    <form method="post" action="delete.php" class="d-flex align-items-stretch w-100">
      
      <!-- Light green input box -->
      <div style="background-color:#d4f8cc; width:180px; border-radius:6px 0 0 6px;">
        <input type="number" class="form-control border-0 text-center fw-semibold"
               id="primaryKey" name="primary_key"
               placeholder="Primary Key" required
               style="background-color:#d4f8cc; height:100%; border-radius:6px 0 0 6px;">
      </div>

      <!-- Red delete button -->
      <button type="submit" class="btn text-white fw-semibold flex-grow-1"
              style="background-color:#dc3545; border:none; border-radius:0 6px 6px 0;">
        Delete Record
      </button>

    </form>
  </div>
</div>






</div>

<?php include('includes/footer.php'); ?>
