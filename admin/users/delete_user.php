<?php
include '../../includes/connect.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$user_id = $_GET['id'] ?? 0;

if (!$user_id) {
    die("Invalid request");
}

$sql = "DELETE FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Deleted</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'Record has been deleted successfully.',
            confirmButtonColor: '#3085d6'
        }).then(() => {
            window.location.href = 'manage_users.php';
        });
    </script>
    </body>
    </html>
    <?php
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Error</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to delete record.',
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>
    </body>
    </html>
    <?php
}

$stmt->close();
$conn->close();
?>
