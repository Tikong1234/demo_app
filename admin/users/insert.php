<?php
include '../../includes/connect.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $lastname   = $_POST['lastname'];
    $firstname  = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $occupation = $_POST['occupation'];
    $birthdate  = $_POST['birthdate'];
    $gender     = $_POST['gender'];

    $fav_color = isset($_POST['fav_color'])
        ? implode(", ", $_POST['fav_color'])
        : '';

    // 🔍 Duplicate check
    $checkSql = "SELECT user_id FROM users WHERE lastname=? AND firstname=? AND middlename=?";
    $stmt_check = $conn->prepare($checkSql);
    $stmt_check->bind_param("sss", $lastname, $firstname, $middlename);
    $stmt_check->execute();
    $stmt_check->store_result();

    // ❌ DUPLICATE
    if ($stmt_check->num_rows > 0) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Duplicate Entry</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Entry',
                text: 'This user already exists.',
                confirmButtonColor: '#d33'
            }).then(() => {
                window.history.back();
            });
        </script>
        </body>
        </html>
        <?php
        exit;
    }

    // ✅ INSERT
    $sql = "INSERT INTO users
            (lastname, firstname, middlename, occupation, birthdate, gender, fav_color)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssss",
        $lastname,
        $firstname,
        $middlename,
        $occupation,
        $birthdate,
        $gender,
        $fav_color
    );

    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Success</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Record inserted successfully.',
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
                text: 'Failed to insert record.'
            });
        </script>
        </body>
        </html>
        <?php
    }

    $stmt->close();
    $stmt_check->close();
    $conn->close();
}
?>
