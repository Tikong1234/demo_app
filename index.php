<?php
session_start();
include("includes/connect.php");

if (isset($_POST['submit'])) {

    $userIdentifier = trim($_POST['userIdentifier']);
    $password = md5($_POST['password']); // ⚠️ For school demo only

    if (!$conn) {
        die("Database connection error.");
    }

    $stmt = $conn->prepare(
        "SELECT id, user_type, password 
         FROM admin 
         WHERE email = ? OR username = ?"
    );

    if ($stmt) {
        $stmt->bind_param("ss", $userIdentifier, $userIdentifier);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $user_type, $hashed_password);
            $stmt->fetch();

            if ($hashed_password === $password) {

                $_SESSION['alogin'] = $userIdentifier;
                $_SESSION['id'] = $id;
                $_SESSION['user_type'] = $user_type;

                $redirectUrl = ($user_type === "admin")
                    ? "admin/users/dashboard.php?admin_id=" . urlencode($id)
                    : "user/dashboard.php?user_id=" . urlencode($id);

                echo "<script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Login successful!',
                            icon: 'success'
                        }).then(() => {
                            window.location.href = '$redirectUrl';
                        });
                    });
                </script>";

            } else {
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function () {
                        Swal.fire('Error', 'Incorrect username or password', 'error');
                    });
                </script>";
            }

        } else {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire('Error', 'No matching user found', 'error');
                });
            </script>";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- SweetAlert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">

<div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

  <h2 class="text-center text-2xl font-bold text-gray-800 mb-2">
    Admin Login
  </h2>

  <p class="text-center text-gray-500 mb-6">
    Sign in to start your session
  </p>

  <form method="post" class="space-y-4">

    <!-- EMAIL -->
    <div>
      <label class="block text-sm font-medium text-gray-600">Email or Username</label>
      <div class="relative">
        <input type="text"
               name="userIdentifier"
               required
               class="w-full rounded-lg border px-4 py-2 pl-10
                      focus:ring-2 focus:ring-red-500 focus:outline-none"
               placeholder="Enter email or username">
        <i class="fa fa-envelope absolute left-3 top-3 text-gray-400"></i>
      </div>
    </div>

    <!-- PASSWORD -->
    <div>
      <label class="block text-sm font-medium text-gray-600">Password</label>
      <div class="relative">
        <input type="password"
               name="password"
               id="password"
               required
               class="w-full rounded-lg border px-4 py-2 pl-10 pr-10
                      focus:ring-2 focus:ring-red-500 focus:outline-none"
               placeholder="Enter password">
        <i class="fa fa-lock absolute left-3 top-3 text-gray-400"></i>
        <i class="fa fa-eye absolute right-3 top-3 cursor-pointer text-gray-500"
           id="togglePassword"></i>
      </div>
    </div>

    <!-- BUTTONS -->
    <button type="submit"
            name="submit"
            class="w-full bg-red-600 hover:bg-red-700
                   text-white py-2 rounded-lg font-semibold">
      Sign In
    </button>

    <button type="button"
            onclick="window.location.href='index.php';"
            class="w-full bg-gray-500 hover:bg-gray-600
                   text-white py-2 rounded-lg font-semibold">
      Cancel
    </button>

  </form>

  <div class="text-center mt-4">
    <a href="forgotpassword.php"
       class="text-red-600 text-sm hover:underline">
      Forgot password?
    </a>
  </div>

</div>

<!-- PASSWORD TOGGLE -->
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
  const password = document.getElementById('password');
  this.classList.toggle('fa-eye');
  this.classList.toggle('fa-eye-slash');
  password.type = password.type === 'password' ? 'text' : 'password';
});
</script>

</body>
</html>
