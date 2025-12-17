<?php
include '../../includes/connect.php';

$user_id = $_GET['id'] ?? 0;

// Fetch existing data
$sql = "SELECT * FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
  die("User not found");
}

// Convert fav_color string to array
$fav_colors = explode(", ", $user['fav_color']);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Update User</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../../css/themes/default/jquery.mobile-1.4.5.min.css"/>
  <script src="../../js/jquery.js"></script>
  <script src="../../js/jquery.mobile-1.4.5.min.js"></script>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<div data-role="page">

  <div data-role="header" data-position="fixed">
    <a href="index.php" data-ajax="false"
       class="ui-btn ui-corner-all ui-icon-back ui-btn-icon-left">Back</a>
    <h1>Update User</h1>
  </div>

  <div role="main" class="ui-content">

    <!-- UPDATE FORM -->
    <form method="post" action="update_process.php" data-ajax="false">

      <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

      <label>Last Name:</label>
      <input type="text" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>

      <label>First Name:</label>
      <input type="text" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>

      <label>Middle Name:</label>
      <input type="text" name="middlename" value="<?php echo htmlspecialchars($user['middlename']); ?>" required>

      <label>Occupation:</label>
      <textarea name="occupation"><?php echo htmlspecialchars($user['occupation']); ?></textarea>

      <label>Birthdate:</label>
      <input type="date" name="birthdate" value="<?php echo $user['birthdate']; ?>" required>

      <!-- GENDER -->
      <fieldset data-role="controlgroup">
        <legend>Gender</legend>

        <input type="radio" name="gender" id="gender-male" value="Male"
          <?php if ($user['gender'] === 'Male') echo 'checked'; ?>>
        <label for="gender-male">Male</label>

        <input type="radio" name="gender" id="gender-female" value="Female"
          <?php if ($user['gender'] === 'Female') echo 'checked'; ?>>
        <label for="gender-female">Female</label>
      </fieldset>

      <!-- FAVORITE COLORS -->
      <fieldset data-role="controlgroup">
        <legend>Favorite Colors</legend>

        <input type="checkbox" name="fav_color[]" id="color-red" value="Red"
          <?php if (in_array('Red', $fav_colors)) echo 'checked'; ?>>
        <label for="color-red">Red</label>

        <input type="checkbox" name="fav_color[]" id="color-green" value="Green"
          <?php if (in_array('Green', $fav_colors)) echo 'checked'; ?>>
        <label for="color-green">Green</label>

        <input type="checkbox" name="fav_color[]" id="color-blue" value="Blue"
          <?php if (in_array('Blue', $fav_colors)) echo 'checked'; ?>>
        <label for="color-blue">Blue</label>
      </fieldset>

      <input type="submit" value="Update User">

    </form>
  </div>

  <div data-role="footer" data-position="fixed">
    <h1>[Marfa]</h1>
  </div>

</div>
</body>
</html>
