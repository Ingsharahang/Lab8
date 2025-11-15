<?php
require_once './includes/header.php';
require_once './db/conn.php';

// Check if ID was provided via GET
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['primary_key'])) {
    $client_id = mysqli_real_escape_string($conn, $_POST['primary_key']);
    $sql = "SELECT * FROM client_info WHERE client_id = '$client_id'";
}
 else {
    $sql = "SELECT * FROM client_info";
}

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">Client Records</h2>

  <?php
  if ($result) {
      if (mysqli_num_rows($result) > 0) {
          echo '<table class="table table-bordered table-striped text-center">';
          echo '<thead class="table-dark">';
          echo '<tr>
                  <th>Client ID</th>
                  <th>Email</th>
                  <th>Address</th>
                  <th>City</th>
                  <th>Province</th>
                  <th>Postal Code</th>
                </tr>';
          echo '</thead>';
          echo '<tbody>';

          while ($row = mysqli_fetch_assoc($result)) {
              echo '<tr>';
              echo '<td>' . htmlspecialchars($row["client_id"]) . '</td>';
              echo '<td>' . htmlspecialchars($row["email"]) . '</td>';
              echo '<td>' . htmlspecialchars($row["address"]) . '</td>';
              echo '<td>' . htmlspecialchars($row["city"]) . '</td>';
              echo '<td>' . htmlspecialchars($row["province"]) . '</td>';
              echo '<td>' . htmlspecialchars($row["postal_code"]) . '</td>';
              echo '</tr>';
          }

          echo '</tbody>';
          echo '</table>';
      } else {
          echo '<p class="text-center text-danger mt-4">No record found for this Client ID.</p>';
      }
  } else {
      echo '<p class="text-danger text-center">Error executing query: ' . mysqli_error($conn) . '</p>';
  }

  mysqli_close($conn);
  ?>
</div>

<?php require_once './includes/footer.php'; ?>
