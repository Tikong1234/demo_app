<?php
session_start();

/* Destroy all session data */
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Logging out...</title>

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
Swal.fire({
    icon: 'success',
    title: 'Logged out',
    text: 'You have been logged out successfully.',
    timer: 1500,
    showConfirmButton: false
}).then(() => {
    window.location.href = "../index.php"; // login page
});
</script>

</body>
</html>
