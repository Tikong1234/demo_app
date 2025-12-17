<?php
include '../../includes/connect.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id    = $_POST['user_id'];
    $lastname   = $_POST['lastname'];
    $firstname  = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $occupation = $_POST['occupation'];
    $birthdate  = $_POST['birthdate'];
    $gender     = $_POST['gender'];

    $fav_color = isset($_POST['fav_color'])
        ? implode(", ", $_POST['fav_color'])
        : '';

    $sql = "UPDATE users SET
              lastname=?,
              firstname=?,
              middlename=?,
              occupation=?,
              birthdate=?,
              gender=?,
              fav_color=?
            WHERE user_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssssi",
        $lastname,
        $firstname,
        $middlename,
        $occupation,
        $birthdate,
        $gender,
        $fav_color,
        $user_id
    );

    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Update Success</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'User updated successfully.',
                confirmButtonColor: '#3085d6'
            }).then(() => {
                window.location.href = 'manage_users.php';
            });
        </script>
        </body>
        </html>
        <?php
    } else {
        echo "Update Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
