<?php
require_once './db/conn.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $primary_key = $_POST['primary_key'];

    // Sanitize and validate
    $primary_key = intval($primary_key);

    if ($primary_key > 0) {
        // Delete query
        $sql = "DELETE FROM client_info WHERE client_id = $primary_key";

        if (mysqli_query($conn, $sql)) {
            echo "
            <script>
              alert('Record with ID $primary_key deleted successfully!');
              window.location.href = 'index.php';
            </script>";
        } else {
            echo "
            <script>
              alert('Error deleting record: " . mysqli_error($conn) . "');
              window.location.href = 'index.php';
            </script>";
        }
    } else {
        echo "
        <script>
          alert('Invalid Primary Key');
          window.location.href = 'index.php';
        </script>";
    }
}

mysqli_close($conn);
?>
